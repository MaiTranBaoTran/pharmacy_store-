
<?php
require_once __DIR__ . '/../core/Auth.php';
require_once __DIR__ . '/../core/Database.php';
require_once __DIR__ . '/../models/Sale.php';
require_once __DIR__ . '/../models/Medicine.php';

class SaleController
{
    public function index() 
    {
        Auth::requireLogin();
        $user = Auth::user();

        if (($user['role'] ?? '') === 'admin') {
            $sales = Sale::all();
        } else {
            $sales = Sale::getByCustomer((int)$user['id']);
        }

        ob_start();
        require __DIR__ . '/../views/sale/index.php';
        $content = ob_get_clean();

        if (($user['role'] ?? '') === 'admin') {
            require __DIR__ . '/../views/layouts/admin.php';
        } else {
            require __DIR__ . '/../views/layouts/user.php';
        }
    }

    public function create() 
    {
        Auth::requireLogin();

        $pdo = Database::pdo();

        $error = $_SESSION['error'] ?? null;
        $success = $_SESSION['success'] ?? null;
        unset($_SESSION['error'], $_SESSION['success']);

        $keyword = trim($_GET['keyword'] ?? '');
        $priceRange = $_GET['price_range'] ?? '';
        $minPrice = $_GET['min_price'] ?? '';
        $maxPrice = $_GET['max_price'] ?? '';
        $sort = $_GET['sort'] ?? 'default';

        $medicines = Medicine::filterForSale($keyword, $priceRange, $minPrice, $maxPrice, $sort);

        $stockRows = $pdo->query("
            SELECT medicine_id, COALESCE(SUM(quantity), 0) AS stock
            FROM batches
            WHERE expiry_date >= CURDATE()
            GROUP BY medicine_id
        ")->fetchAll(PDO::FETCH_ASSOC);

        $stockMap = [];
        foreach ($stockRows as $row) {
            $stockMap[$row['medicine_id']] = (int)$row['stock'];
        }

        $cartCount = count($_SESSION['cart'] ?? []);
        $user = Auth::user();

        ob_start();
        require __DIR__ . '/../views/sale/create.php';
        $content = ob_get_clean();

        if (($user['role'] ?? '') === 'admin') {
            require __DIR__ . '/../views/layouts/admin.php';
        } else {
            require __DIR__ . '/../views/layouts/user.php';
        }
    }

    public function store() // Xem chi tiết đơn hàng
    {
        Auth::requireLogin();
        $user = Auth::user();

        if (($user['role'] ?? '') === 'admin') {
            $_SESSION['error'] = 'Admin không thể đặt đơn theo luồng user.';
            header('Location: /pharmacy/public/sale/index');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /pharmacy/public/cart/index');
            exit;
        }

        $cart = $_SESSION['cart'] ?? [];
        $note = trim($_POST['note'] ?? '');

        if (empty($cart)) {
            $_SESSION['error'] = 'Giỏ hàng đang trống.';
            header('Location: /pharmacy/public/cart/index');
            exit;
        }

        try {
            Sale::createPending([
                'customer_id' => (int)$user['id'],
                'customer_name' => $user['name'] ?? null,
                'note' => $note
            ], $cart);

            unset($_SESSION['cart']);
            $_SESSION['success'] = 'Đơn hàng đã được gửi và đang chờ quản trị duyệt.';
        } catch (Throwable $e) {
            $_SESSION['error'] = 'Không thể tạo đơn hàng: ' . $e->getMessage();
        }

        header('Location: /pharmacy/public/sale/index');
        exit;
    }

    public function approve() // Duyệt đơn hàng
    {
        Auth::requireLogin();
        $user = Auth::user();

        if (($user['role'] ?? '') !== 'admin') {
            die('Bạn không có quyền duyệt đơn.');
        }

        $id = (int)($_GET['id'] ?? 0);

        if ($id <= 0) {
            $_SESSION['error'] = 'ID đơn hàng không hợp lệ.';
            header('Location: /pharmacy/public/sale/index');
            exit;
        }

        $ok = Sale::approveOrder($id, (int)$user['id']);

        if ($ok) {
            $_SESSION['success'] = 'Đã duyệt đơn hàng thành công.';
        } else {
            $_SESSION['error'] = 'Duyệt đơn thất bại.';
        }

        header('Location: /pharmacy/public/sale/index');
        exit;
    }

    public function reject() // Từ chối đơn hàng
    {
        Auth::requireLogin();
        $user = Auth::user();

        if (($user['role'] ?? '') !== 'admin') {
            die('Bạn không có quyền từ chối đơn.');
        }

        $id = (int)($_GET['id'] ?? 0);

        if ($id <= 0) {
            $_SESSION['error'] = 'ID đơn hàng không hợp lệ.';
            header('Location: /pharmacy/public/sale/index');
            exit;
        }

        $ok = Sale::rejectOrder($id, (int)$user['id']);

        if ($ok) {
            $_SESSION['success'] = 'Đã từ chối đơn hàng.';
        } else {
            $_SESSION['error'] = 'Từ chối đơn thất bại.';
        }

        header('Location: /pharmacy/public/sale/index');
        exit;
    }

    public function cancel() 
    {
        Auth::requireLogin();
        $user = Auth::user();

        $id = (int)($_GET['id'] ?? 0);

        if ($id <= 0) {
            $_SESSION['error'] = 'ID đơn hàng không hợp lệ.';
            header('Location: /pharmacy/public/sale/index');
            exit;
        }

        $sale = Sale::findById($id);

        if (!$sale) {
            $_SESSION['error'] = 'Không tìm thấy đơn hàng.';
            header('Location: /pharmacy/public/sale/index');
            exit;
        }

        if (($user['role'] ?? '') !== 'admin' && (int)$sale['customer_id'] !== (int)$user['id']) {
            $_SESSION['error'] = 'Bạn không có quyền hủy đơn hàng này.';
            header('Location: /pharmacy/public/sale/index');
            exit;
        }

        if (($sale['status'] ?? '') !== 'pending') {
            $_SESSION['error'] = 'Chỉ có thể hủy đơn hàng khi đang chờ duyệt.';
            header('Location: /pharmacy/public/sale/index');
            exit;
        }

        $ok = Sale::cancelOrder($id);

        if ($ok) {
            $_SESSION['success'] = 'Đã hủy đơn hàng thành công.';
        } else {
            $_SESSION['error'] = 'Hủy đơn hàng thất bại.';
        }

        header('Location: /pharmacy/public/sale/index');
        exit;
    }

    public function invoice() 
    {
        Auth::requireLogin();

        $user = Auth::user();
        $id = (int)($_GET['id'] ?? 0);

        if ($id <= 0) {
            $_SESSION['error'] = 'Hóa đơn không hợp lệ.';
            header('Location: /pharmacy/public/sale/index');
            exit;
        }

        $sale = Sale::findInvoiceById($id);

        if (!$sale) {
            $_SESSION['error'] = 'Không tìm thấy hóa đơn.';
            header('Location: /pharmacy/public/sale/index');
            exit;
        }

        if (($sale['status'] ?? '') !== 'approved') {
            $_SESSION['error'] = 'Đơn hàng chưa được duyệt nên chưa thể xem hóa đơn.';
            header('Location: /pharmacy/public/sale/index');
            exit;
        }

        if (($user['role'] ?? '') !== 'admin' && (int)$sale['customer_id'] !== (int)$user['id']) {
            die('Bạn không có quyền xem hóa đơn này.');
        }

        $invoiceItems = Sale::getInvoiceItems($id);

        ob_start();
        require __DIR__ . '/../views/sale/invoice.php';
        $content = ob_get_clean();

        if (($user['role'] ?? '') === 'admin') {
            require __DIR__ . '/../views/layouts/admin.php';
        } else {
            require __DIR__ . '/../views/layouts/user.php';
        }
    }
}