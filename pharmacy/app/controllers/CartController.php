
<?php
require_once __DIR__ . '/../core/Auth.php';
require_once __DIR__ . '/../core/Database.php';
require_once __DIR__ . '/../core/Cart.php';
require_once __DIR__ . '/../models/Sale.php';

class CartController
{
    public function index()
    {
        Auth::requireLogin();

        $items = Cart::all();
        $totalAmount = Cart::totalAmount();
        $error = $_SESSION['error'] ?? null;
        $success = $_SESSION['success'] ?? null;

        unset($_SESSION['error'], $_SESSION['success']);

        $user = Auth::user();

        ob_start();
        require __DIR__ . '/../views/cart/index.php';
        $content = ob_get_clean();

        if (($user['role'] ?? '') === 'admin') {
            require __DIR__ . '/../views/layouts/admin.php';
        } else {
            require __DIR__ . '/../views/layouts/user.php';
        }
    }

    public function add()
    {
        Auth::requireLogin();

        $pdo = Database::pdo();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $medicineId = (int)($_POST['medicine_id'] ?? 0);
            $quantity = (int)($_POST['quantity'] ?? 0);
            $unitPrice = (float)($_POST['unit_price'] ?? 0);

            if ($medicineId > 0 && $quantity > 0 && $unitPrice > 0) {
                $stmt = $pdo->prepare("
                    SELECT id, name
                    FROM medicines
                    WHERE id = ?
                    LIMIT 1
                ");
                $stmt->execute([$medicineId]);
                $medicine = $stmt->fetch(PDO::FETCH_ASSOC);

                if ($medicine) {
                    Cart::add($medicine, $quantity, $unitPrice);
                    $_SESSION['success'] = 'Đã thêm "' . $medicine['name'] . '" vào giỏ hàng.';
                } else {
                    $_SESSION['error'] = 'Không tìm thấy thuốc.';
                }
            } else {
                $_SESSION['error'] = 'Thông tin thêm giỏ hàng không hợp lệ.';
            }
        }

        header('Location: /pharmacy/public/sale/create');
        exit;
    }

    public function update()
    {
        Auth::requireLogin();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $medicineId = (int)($_POST['medicine_id'] ?? 0);
            $quantity = (int)($_POST['quantity'] ?? 0);

            Cart::update($medicineId, $quantity);
            $_SESSION['success'] = 'Đã cập nhật giỏ hàng.';
        }

        header('Location: /pharmacy/public/cart/index');
        exit;
    }

    public function remove()
    {
        Auth::requireLogin();

        $medicineId = (int)($_GET['id'] ?? 0);
        Cart::remove($medicineId);

        $_SESSION['success'] = 'Đã xóa thuốc khỏi giỏ hàng.';
        header('Location: /pharmacy/public/cart/index');
        exit;
    }

   public function checkout()
{
    Auth::requireLogin();

    $items = Cart::all();

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Location: /pharmacy/public/cart/index');
        exit;
    }

    if (empty($items)) {
        $_SESSION['error'] = 'Giỏ hàng đang trống.';
        header('Location: /pharmacy/public/cart/index');
        exit;
    }

    $user = Auth::user();
    $customerName = trim($_POST['customer_name'] ?? '');
    $note = trim($_POST['note'] ?? '');

    try {
        Sale::createPending([
            'customer_id'   => (int)$user['id'],
            'customer_name' => $customerName !== '' ? $customerName : ($user['name'] ?? null),
            'note'          => $note !== '' ? $note : null
        ], array_values($items));

        Cart::clear();
        $_SESSION['success'] = 'Đặt đơn thành công. Đơn hàng đang chờ quản trị duyệt.';
        header('Location: /pharmacy/public/sale/index');
        exit;
    } catch (Throwable $e) {
        $_SESSION['error'] = 'Đặt đơn thất bại: ' . $e->getMessage();
        header('Location: /pharmacy/public/cart/index');
        exit;
    }
}
}