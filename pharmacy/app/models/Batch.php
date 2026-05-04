<?php
require_once __DIR__ . '/../core/Database.php';

class Batch
{
    // Tạo lô thuốc
    public static function create($data)
    {
        $pdo = Database::pdo();

        $stmt = $pdo->prepare("
            INSERT INTO batches (
                medicine_id,
                quantity,
                import_price,
                expiry_date
            )
            VALUES (?, ?, ?, ?)
        ");

        return $stmt->execute([
            (int)($data['medicine_id'] ?? 0),
            (int)($data['quantity'] ?? 0),
            (float)($data['import_price'] ?? 0),
            $data['expiry_date'] ?? null
        ]);
    }

    // Lấy tất cả lô của 1 thuốc
    public static function byMedicine($medicineId)
    {
        $pdo = Database::pdo();

        $stmt = $pdo->prepare("
            SELECT *
            FROM batches
            WHERE medicine_id = ?
            ORDER BY expiry_date ASC, id ASC
        ");

        $stmt->execute([(int)$medicineId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Lấy lô mới nhất của 1 thuốc
    public static function findLatestByMedicineId($medicineId)
    {
        $pdo = Database::pdo();

        $stmt = $pdo->prepare("
            SELECT *
            FROM batches
            WHERE medicine_id = ?
            ORDER BY id DESC
            LIMIT 1
        ");

        $stmt->execute([(int)$medicineId]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Cập nhật lô thuốc
    public static function update($id, $data)
    {
        $pdo = Database::pdo();

        $stmt = $pdo->prepare("
            UPDATE batches
            SET
                quantity = ?,
                expiry_date = ?,
                import_price = ?
            WHERE id = ?
        ");

        return $stmt->execute([
            (int)($data['quantity'] ?? 0),
            $data['expiry_date'] ?? null,
            (float)($data['import_price'] ?? 0),
            (int)$id
        ]);
    }

    // Xóa toàn bộ lô theo medicine_id
    public static function deleteByMedicineId($medicineId)
    {
        $pdo = Database::pdo();

        $stmt = $pdo->prepare("
            DELETE FROM batches
            WHERE medicine_id = ?
        ");

        return $stmt->execute([(int)$medicineId]);
    }

    // Tồn kho của 1 thuốc, chỉ tính lô còn hạn
    public static function stockByMedicine($medicineId): int
    {
        $pdo = Database::pdo();

        $stmt = $pdo->prepare("
            SELECT COALESCE(SUM(quantity), 0) AS stock
            FROM batches
            WHERE medicine_id = ?
              AND expiry_date >= CURDATE()
        ");

        $stmt->execute([(int)$medicineId]);

        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return (int)($row['stock'] ?? 0);
    }

    // Tồn kho tất cả thuốc, chỉ tính lô còn hạn
    public static function stockAll(): array
    {
        $pdo = Database::pdo();

        $stmt = $pdo->query("
            SELECT
                medicine_id,
                COALESCE(SUM(quantity), 0) AS stock
            FROM batches
            WHERE expiry_date >= CURDATE()
            GROUP BY medicine_id
        ");

        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $map = [];
        foreach ($rows as $row) {
            $map[(int)$row['medicine_id']] = (int)$row['stock'];
        }

        return $map;
    }

    // Tổng tồn kho tất cả thuốc, kể cả hết hạn
    public static function stockMap(): array
    {
        $pdo = Database::pdo();

        $stmt = $pdo->query("
            SELECT
                medicine_id,
                COALESCE(SUM(quantity), 0) AS total_stock
            FROM batches
            GROUP BY medicine_id
        ");

        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $map = [];
        foreach ($rows as $row) {
            $map[(int)$row['medicine_id']] = (int)$row['total_stock'];
        }

        return $map;
    }

    // Danh sách thuốc sắp hết hạn
    public static function expiringSoon(int $days = 30): array
    {
        $pdo = Database::pdo();

        $stmt = $pdo->prepare("
            SELECT 
                b.id AS batch_id,
                b.medicine_id,
                m.name AS medicine_name,
                m.unit,
                b.quantity,
                b.import_price,
                b.expiry_date,
                DATEDIFF(b.expiry_date, CURDATE()) AS days_left
            FROM batches b
            JOIN medicines m ON m.id = b.medicine_id
            WHERE b.quantity > 0
              AND b.expiry_date >= CURDATE()
              AND DATEDIFF(b.expiry_date, CURDATE()) <= ?
            ORDER BY b.expiry_date ASC, b.id ASC
        ");

        $stmt->execute([$days]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Đếm số lô đã hết hạn
    public static function countExpired(): int
    {
        $pdo = Database::pdo();

        $stmt = $pdo->query("
            SELECT COUNT(*)
            FROM batches
            WHERE expiry_date < CURDATE()
        ");

        return (int)$stmt->fetchColumn();
    }

    // Đếm số lô sắp hết hạn trong X ngày
    public static function countExpiringWithinDays(int $days): int
    {
        $pdo = Database::pdo();

        $stmt = $pdo->prepare("
            SELECT COUNT(*)
            FROM batches
            WHERE expiry_date >= CURDATE()
              AND expiry_date <= DATE_ADD(CURDATE(), INTERVAL ? DAY)
        ");

        $stmt->execute([$days]);

        return (int)$stmt->fetchColumn();
    }

    // Đếm số lô còn hạn sau X ngày
    public static function countValidAfterDays(int $days = 30): int
    {
        $pdo = Database::pdo();

        $stmt = $pdo->prepare("
            SELECT COUNT(*)
            FROM batches
            WHERE expiry_date > DATE_ADD(CURDATE(), INTERVAL ? DAY)
        ");

        $stmt->execute([$days]);

        return (int)$stmt->fetchColumn();
    }
    public static function expiredBatches(): array
{
    $pdo = Database::pdo();

    $stmt = $pdo->query("
        SELECT 
            b.id AS batch_id,
            b.medicine_id,
            m.name AS medicine_name,
            m.unit,
            b.quantity,
            b.import_price,
            b.expiry_date,
            DATEDIFF(b.expiry_date, CURDATE()) AS days_left
        FROM batches b
        JOIN medicines m ON m.id = b.medicine_id
        WHERE b.quantity > 0
          AND b.expiry_date < CURDATE()
        ORDER BY b.expiry_date ASC, b.id ASC
    ");

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
public static function daysUntilExpiry(string $expiryDate): int
{
    $today = new DateTime(date('Y-m-d'));
    $expiry = new DateTime($expiryDate);

    $diff = $today->diff($expiry);

    return (int)$diff->format('%r%a');
}
public static function allWithExpiryDays(): array
{
    $pdo = Database::pdo();

    $stmt = $pdo->query("
        SELECT 
            b.*, 
            m.name AS medicine_name,
            DATEDIFF(b.expiry_date, CURDATE()) AS days_left
        FROM batches b
        JOIN medicines m ON m.id = b.medicine_id
        ORDER BY b.expiry_date ASC
    ");

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
}