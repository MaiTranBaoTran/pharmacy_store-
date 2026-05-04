
<?php

require_once __DIR__ . '/../core/Auth.php';
require_once __DIR__ . '/../core/Database.php';
require_once __DIR__ . '/../models/Sale.php';

class DashboardController
{
    public function index()
    {
        Auth::requireLogin();

        $pdo = Database::pdo();

        $totalMedicines = $pdo->query("
            SELECT COUNT(*)
            FROM medicines
        ")->fetchColumn();

        $totalStock = $pdo->query("
            SELECT COALESCE(SUM(quantity),0)
            FROM batches
            WHERE expiry_date >= CURDATE()
        ")->fetchColumn();

        $expiring = $pdo->query("
            SELECT COUNT(*)
            FROM batches
            WHERE expiry_date >= CURDATE()
              AND expiry_date <= DATE_ADD(CURDATE(), INTERVAL 30 DAY)
        ")->fetchColumn();

        $expired = $pdo->query("
            SELECT COUNT(*)
            FROM batches
            WHERE expiry_date < CURDATE()
        ")->fetchColumn();

        $todaySales = Sale::todayCount();

        $stockChart = $pdo->query("
            SELECT m.name, COALESCE(SUM(b.quantity), 0) AS stock
            FROM medicines m
            LEFT JOIN batches b ON m.id = b.medicine_id
            GROUP BY m.id, m.name
            ORDER BY stock DESC
            LIMIT 5
        ")->fetchAll(PDO::FETCH_ASSOC);

        $chartLabels = array_column($stockChart, 'name');
        $chartData = array_column($stockChart, 'stock');

        $salesChart = Sale::salesLast7Days();
        $salesLabels = array_column($salesChart, 'day');
        $salesData = array_column($salesChart, 'total');

        ob_start();
        require __DIR__ . '/../views/dashboard/index.php';
        $content = ob_get_clean();

        require __DIR__ . '/../views/layouts/admin.php';
    }
}