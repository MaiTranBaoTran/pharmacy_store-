
<?php
require_once __DIR__ . '/../core/Auth.php';
require_once __DIR__ . '/../models/Medicine.php';

class InventoryController
{
    public function index() 
    {
        Auth::requireLogin();

        $medicines = Medicine::allWithStock();
        $user = Auth::user();

        ob_start();
        require __DIR__ . '/../views/inventory/index.php';
        $content = ob_get_clean();

        if (($user['role'] ?? '') === 'admin') {
            require __DIR__ . '/../views/layouts/admin.php';
        } else {
            require __DIR__ . '/../views/layouts/user.php';
        }
    }
    
}