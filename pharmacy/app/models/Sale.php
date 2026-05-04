<?php
require_once __DIR__ . '/../core/Database.php';

class Sale
{
    public static function all(): array
    {
        $pdo = Database::pdo();

        $stmt = $pdo->query("
            SELECT 
                s.*,
                c.name AS customer_user_name,
                a.name AS seller_name
            FROM sales s
            LEFT JOIN users c ON c.id = s.customer_id
            LEFT JOIN users a ON a.id = s.approved_by
            ORDER BY s.id DESC
        ");

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function getByCustomer(int $customerId): array
    {
        $pdo = Database::pdo();

        $stmt = $pdo->prepare("
            SELECT 
                s.*,
                c.name AS customer_user_name,
                a.name AS seller_name
            FROM sales s
            LEFT JOIN users c ON c.id = s.customer_id
            LEFT JOIN users a ON a.id = s.approved_by
            WHERE s.customer_id = ?
            ORDER BY s.id DESC
        ");

        $stmt->execute([$customerId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function findById(int $saleId): ?array
    {
        $pdo = Database::pdo();

        $stmt = $pdo->prepare("
            SELECT 
                s.*,
                c.name AS customer_user_name,
                a.name AS seller_name
            FROM sales s
            LEFT JOIN users c ON c.id = s.customer_id
            LEFT JOIN users a ON a.id = s.approved_by
            WHERE s.id = ?
            LIMIT 1
        ");
        $stmt->execute([$saleId]);

        $sale = $stmt->fetch(PDO::FETCH_ASSOC);
        return $sale ?: null;
    }

    public static function createPending(array $data, array $cartItems): int
    {
        $pdo = Database::pdo();

        try {
            $pdo->beginTransaction();

            $totalAmount = 0;
            foreach ($cartItems as $item) {
                $quantity = (int)($item['quantity'] ?? 0);
                $unitPrice = (float)($item['price'] ?? $item['unit_price'] ?? 0);
                $totalAmount += $quantity * $unitPrice;
            }

            $stmtSale = $pdo->prepare("
                INSERT INTO sales (
                    customer_id,
                    customer_name,
                    note,
                    status,
                    approved_by,
                    approved_at,
                    total_amount,
                    created_at
                )
                VALUES (?, ?, ?, 'pending', NULL, NULL, ?, NOW())
            ");

            $stmtSale->execute([
                $data['customer_id'],
                $data['customer_name'] ?? null,
                $data['note'] ?? null,
                $totalAmount
            ]);

            $saleId = (int)$pdo->lastInsertId();

            $stmtItem = $pdo->prepare("
                INSERT INTO sale_items (sale_id, medicine_id, quantity, unit_price, subtotal)
                VALUES (?, ?, ?, ?, ?)
            ");

            foreach ($cartItems as $item) {
                $medicineId = (int)$item['medicine_id'];
                $quantity = (int)$item['quantity'];
                $unitPrice = (float)($item['price'] ?? $item['unit_price'] ?? 0);
                $subtotal = $quantity * $unitPrice;

                $stmtItem->execute([
                    $saleId,
                    $medicineId,
                    $quantity,
                    $unitPrice,
                    $subtotal
                ]);
            }

            $pdo->commit();
            return $saleId;
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $e;
        }
    }

    public static function approveOrder(int $saleId, int $adminId): bool
    {
        $pdo = Database::pdo();

        try {
            $pdo->beginTransaction();

            $checkSale = $pdo->prepare("SELECT status FROM sales WHERE id = ? LIMIT 1");
            $checkSale->execute([$saleId]);
            $sale = $checkSale->fetch(PDO::FETCH_ASSOC);

            if (!$sale) {
                throw new Exception('Không tìm thấy đơn hàng.');
            }

            if (($sale['status'] ?? '') !== 'pending') {
                throw new Exception('Đơn hàng này không còn ở trạng thái chờ duyệt.');
            }

            $stmt = $pdo->prepare("
                SELECT medicine_id, quantity
                FROM sale_items
                WHERE sale_id = ?
            ");
            $stmt->execute([$saleId]);
            $items = $stmt->fetchAll(PDO::FETCH_ASSOC);

            if (!$items) {
                throw new Exception('Không tìm thấy chi tiết đơn hàng.');
            }

            foreach ($items as $item) {
                $medicineId = (int)$item['medicine_id'];
                $quantityNeed = (int)$item['quantity'];

                $stockStmt = $pdo->prepare("
                    SELECT COALESCE(SUM(quantity), 0)
                    FROM batches
                    WHERE medicine_id = ?
                      AND expiry_date >= CURDATE()
                ");
                $stockStmt->execute([$medicineId]);
                $stock = (int)$stockStmt->fetchColumn();

                if ($stock < $quantityNeed) {
                    throw new Exception('Không đủ tồn kho để duyệt đơn.');
                }

                $batchStmt = $pdo->prepare("
                    SELECT id, quantity
                    FROM batches
                    WHERE medicine_id = ?
                      AND expiry_date >= CURDATE()
                      AND quantity > 0
                    ORDER BY expiry_date ASC, id ASC
                ");
                $batchStmt->execute([$medicineId]);
                $batches = $batchStmt->fetchAll(PDO::FETCH_ASSOC);

                $remain = $quantityNeed;

                foreach ($batches as $batch) {
                    if ($remain <= 0) {
                        break;
                    }

                    $available = (int)$batch['quantity'];
                    $take = min($remain, $available);

                    $updateBatch = $pdo->prepare("
                        UPDATE batches
                        SET quantity = quantity - ?
                        WHERE id = ?
                    ");
                    $updateBatch->execute([$take, $batch['id']]);

                    $remain -= $take;
                }

                if ($remain > 0) {
                    throw new Exception('Không thể trừ đủ tồn kho.');
                }
            }

            $updateSale = $pdo->prepare("
                UPDATE sales
                SET status = 'approved',
                    approved_by = ?,
                    approved_at = NOW()
                WHERE id = ?
            ");
            $updateSale->execute([$adminId, $saleId]);

            $pdo->commit();
            return true;
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            return false;
        }
    }

    public static function rejectOrder(int $saleId, int $adminId): bool
    {
        $pdo = Database::pdo();

        $stmt = $pdo->prepare("
            UPDATE sales
            SET status = 'rejected',
                approved_by = ?,
                approved_at = NOW()
            WHERE id = ?
              AND status = 'pending'
        ");

        return $stmt->execute([$adminId, $saleId]);
    }

    public static function cancelOrder(int $saleId): bool
    {
        $pdo = Database::pdo();

        $stmt = $pdo->prepare("
            UPDATE sales
            SET status = 'cancelled'
            WHERE id = ?
              AND status = 'pending'
        ");

        return $stmt->execute([$saleId]);
    }

    public static function todayCount(): int
    {
        $pdo = Database::pdo();

        return (int)$pdo->query("
            SELECT COUNT(*)
            FROM sales
            WHERE DATE(created_at) = CURDATE()
        ")->fetchColumn();
    }

    public static function salesLast7Days(): array
    {
        $pdo = Database::pdo();

        return $pdo->query("
            SELECT DATE(created_at) AS day, COUNT(*) AS total
            FROM sales
            WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
            GROUP BY DATE(created_at)
            ORDER BY day ASC
        ")->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function findInvoiceById(int $saleId): ?array
    {
        $pdo = Database::pdo();

        $stmt = $pdo->prepare("
            SELECT 
                s.*,
                c.name AS customer_user_name,
                a.name AS seller_name
            FROM sales s
            LEFT JOIN users c ON c.id = s.customer_id
            LEFT JOIN users a ON a.id = s.approved_by
            WHERE s.id = ?
            LIMIT 1
        ");
        $stmt->execute([$saleId]);
        $sale = $stmt->fetch(PDO::FETCH_ASSOC);

        return $sale ?: null;
    }

    public static function getInvoiceItems(int $saleId): array
    {
        $pdo = Database::pdo();

        $stmt = $pdo->prepare("
            SELECT 
                si.*,
                m.name AS medicine_name,
                m.unit AS medicine_unit
            FROM sale_items si
            LEFT JOIN medicines m ON m.id = si.medicine_id
            WHERE si.sale_id = ?
            ORDER BY si.id ASC
        ");
        $stmt->execute([$saleId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}