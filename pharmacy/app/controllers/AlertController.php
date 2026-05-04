
<?php
require_once __DIR__ . '/../core/Auth.php';
require_once __DIR__ . '/../models/Batch.php';

class AlertController
{
    public function expiring()
    {
        Auth::requireLogin();

        $days = isset($_GET['days']) ? (int)($_GET['days'] ?? 30) : 30;
        if ($days <= 0) {
            $days = 30;
        }

        // Danh sách sắp hết hạn trong X ngày
        $rows = Batch::expiringSoon($days);

        // Danh sách đã hết hạn
        $expiredRows = Batch::expiredBatches();

        // Thống kê
        $expiredCount = Batch::countExpired();
        $expiring7Count = Batch::countExpiringWithinDays(7);
        $expiring30Count = Batch::countExpiringWithinDays(30);
        $validCount = Batch::countValidAfterDays(30);

        $user = Auth::user();

        ob_start();
        require __DIR__ . '/../views/alert/expiring.php';
        $content = ob_get_clean();

        if (($user['role'] ?? '') === 'admin') {
            require __DIR__ . '/../views/layouts/admin.php';
        } else {
            require __DIR__ . '/../views/layouts/user.php';
        }
    }
}