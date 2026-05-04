
<?php
require_once __DIR__ . '/../core/Auth.php';
require_once __DIR__ . '/../models/Medicine.php';
require_once __DIR__ . '/../models/Batch.php';

class BatchController
{
    public function create()
    {
        Auth::requireLogin();

        $medicines = Medicine::all();
        $user = Auth::user();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Batch::create($_POST);
            header('Location: /pharmacy/public/medicine/index');
            exit;
        }

        ob_start();
        require __DIR__ . '/../views/batch/create.php';
        $content = ob_get_clean();

        if (($user['role'] ?? '') === 'admin') {
            require __DIR__ . '/../views/layouts/admin.php';
        } else {
            require __DIR__ . '/../views/layouts/user.php';
        }
    }
    public static function countExpired(): int
{
    $pdo = Database::pdo();

    return (int)$pdo->query("
        SELECT COUNT(*)
        FROM batches
        WHERE expiry_date < CURDATE()
    ")->fetchColumn();
}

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

public static function expiringSoon(int $days = 30): array
{
    $pdo = Database::pdo();

    $stmt = $pdo->prepare("
        SELECT
            b.id AS batch_id,
            m.name AS medicine_name,
            b.quantity,
            b.expiry_date
        FROM batches b
        JOIN medicines m ON m.id = b.medicine_id
        WHERE b.expiry_date <= DATE_ADD(CURDATE(), INTERVAL ? DAY)
        ORDER BY b.expiry_date ASC
    ");
    $stmt->execute([$days]);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
}