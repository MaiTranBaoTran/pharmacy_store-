
<?php
require_once __DIR__ . '/../core/Auth.php';
require_once __DIR__ . '/../models/User.php';

class AccountController
{
    private function requireAdmin(): void
    {
        Auth::requireLogin();

        $user = Auth::user();
        if (!$user || ($user['role'] ?? '') !== 'admin') {
            http_response_code(403);
            exit('Bạn không có quyền truy cập chức năng này.');
        }
    }

    public function index(): void
    {
        $this->requireAdmin();

        $users = User::allForAdmin();
        $success = $_GET['success'] ?? '';
        $error = $_GET['error'] ?? '';

        ob_start();
        require __DIR__ . '/../views/account/index.php';
        $content = ob_get_clean();

        require __DIR__ . '/../views/layouts/admin.php';
    }

    public function create(): void
    {
        $this->requireAdmin();

        $roles = User::getRoles();
        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['name'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $phone = trim($_POST['phone'] ?? '');
            $address = trim($_POST['address'] ?? '');
            $password = $_POST['password'] ?? '';
            $role_id = (int)($_POST['role_id'] ?? 2);

            if ($name === '' || $email === '' || $password === '') {
                $error = 'Vui lòng nhập đầy đủ họ tên, email và mật khẩu.';
            } elseif (User::findAnyByEmail($email)) {
                $error = 'Email đã tồn tại.';
            } else {
                User::createByAdmin([
                    'name' => $name,
                    'email' => $email,
                    'phone' => $phone,
                    'address' => $address,
                    'password' => $password,
                    'role_id' => $role_id,
                    'is_active' => isset($_POST['is_active']),
                ]);

                header('Location: /pharmacy/public/account/index?success=Thêm tài khoản thành công');
                exit;
            }
        }

        ob_start();
        require __DIR__ . '/../views/account/create.php';
        $content = ob_get_clean();

        require __DIR__ . '/../views/layouts/admin.php';
    }

    public function edit(): void
    {
        $this->requireAdmin();

        $id = (int)($_GET['id'] ?? 0);
        $userEdit = User::findAnyById($id);
        $roles = User::getRoles();
        $error = '';

        if (!$userEdit) {
            header('Location: /pharmacy/public/account/index?error=Không tìm thấy tài khoản');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['name'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $phone = trim($_POST['phone'] ?? '');
            $address = trim($_POST['address'] ?? '');
            $role_id = (int)($_POST['role_id'] ?? 2);
            $newPassword = $_POST['password'] ?? '';

            if ($name === '' || $email === '') {
                $error = 'Vui lòng nhập đầy đủ họ tên và email.';
            } else {
                $exist = User::findAnyByEmail($email);

                if ($exist && (int)$exist['id'] !== $id) {
                    $error = 'Email đã được sử dụng bởi tài khoản khác.';
                } else {
                    User::updateByAdmin($id, [
                        'name' => $name,
                        'email' => $email,
                        'phone' => $phone,
                        'address' => $address,
                        'role_id' => $role_id,
                        'is_active' => isset($_POST['is_active']),
                    ]);

                    if ($newPassword !== '') {
                        User::updatePassword($id, password_hash($newPassword, PASSWORD_DEFAULT));
                    }

                    header('Location: /pharmacy/public/account/index?success=Cập nhật tài khoản thành công');
                    exit;
                }
            }
        }

        ob_start();
        require __DIR__ . '/../views/account/edit.php';
        $content = ob_get_clean();

        require __DIR__ . '/../views/layouts/admin.php';
    }

    public function delete(): void
    {
        $this->requireAdmin();

        $id = (int)($_GET['id'] ?? 0);
        $currentUser = Auth::user();

        if ($id > 0) {
            if ((int)$currentUser['id'] === $id) {
                header('Location: /pharmacy/public/account/index?error=Không thể xóa chính tài khoản đang đăng nhập');
                exit;
            }

            User::deleteByAdmin($id);
        }

        header('Location: /pharmacy/public/account/index?success=Xóa tài khoản thành công');
        exit;
    }
}