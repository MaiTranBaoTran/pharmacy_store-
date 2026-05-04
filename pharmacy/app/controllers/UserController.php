
<?php
require_once __DIR__ . '/../core/Auth.php';
require_once __DIR__ . '/../models/User.php';

class UserController
{
    private function startSession(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    private function render(string $view, array $data = []): void
    {
        extract($data);

        ob_start();
        require __DIR__ . '/../views/' . $view . '.php';
        $content = ob_get_clean();

        require __DIR__ . '/../views/layouts/user.php';
    }

    private function redirect(string $path): void
    {
        header('Location: ' . $path);
        exit;
    }

    private function setFlash(string $key, $value): void
    {
        $this->startSession();
        $_SESSION[$key] = $value;
    }

    private function getFlash(string $key, $default = null)
    {
        $this->startSession();

        $value = $_SESSION[$key] ?? $default;
        unset($_SESSION[$key]);

        return $value;
    }

    private function getCurrentUser(): ?array
    {
        $authUser = Auth::user();

        if (!$authUser || !isset($authUser['id'])) {
            return null;
        }

        $user = User::findById((int)$authUser['id']);

        return $user ?: $authUser;
    }

    private function refreshSessionUser(array $user): void
    {
        $this->startSession();
        $_SESSION['user'] = $user;
    }

    public function index(): void 
    {
        Auth::requireLogin();

        $user = $this->getCurrentUser();

        $this->render('user/index', [
            'user' => $user
        ]);
    }

    public function profile(): void
    {
        Auth::requireLogin();

        $user = $this->getCurrentUser();

        $this->render('user/profile', [
            'user' => $user
        ]);
    }

    public function edit(): void
    {
        Auth::requireLogin();

        $user = $this->getCurrentUser();

        $errors = $this->getFlash('errors', []);
        $success = $this->getFlash('success', '');

        $this->render('user/edit', [
            'user' => $user,
            'errors' => $errors,
            'success' => $success
        ]);
    }

    public function update(): void
    {
        Auth::requireLogin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/pharmacy/public/user/edit');
        }

        $currentUser = $this->getCurrentUser();

        if (!$currentUser || !isset($currentUser['id'])) {
            $this->setFlash('errors', ['Không tìm thấy tài khoản người dùng.']);
            $this->redirect('/pharmacy/public/user/edit');
        }

        $id = (int)$currentUser['id'];

        $name = trim($_POST['name'] ?? '');
        if ($name === '') {
            $name = trim($_POST['fullname'] ?? '');
        }

        $email = trim($_POST['email'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $address = trim($_POST['address'] ?? '');

        $errors = [];

        if ($name === '') {
            $errors[] = 'Họ tên không được để trống.';
        }

        if ($email === '') {
            $errors[] = 'Email không được để trống.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Email không đúng định dạng.';
        }

        if ($phone !== '' && !preg_match('/^[0-9+\-\s]{8,15}$/', $phone)) {
            $errors[] = 'Số điện thoại không hợp lệ.';
        }

        $existingEmail = null;
        if ($email !== '') {
            $existingEmail = User::findByEmail($email);
            if ($existingEmail && (int)$existingEmail['id'] !== $id) {
                $errors[] = 'Email đã tồn tại.';
            }
        }

        if (!empty($errors)) {
            $this->setFlash('errors', $errors);
            $this->redirect('/pharmacy/public/user/edit');
        }

        $updated = User::updateProfile($id, [
            'name' => $name,
            'email' => $email,
            'phone' => $phone,
            'address' => $address
        ]);

        if ($updated) {
            $freshUser = User::findById($id);

            if ($freshUser) {
                $this->refreshSessionUser($freshUser);
            }

            $this->setFlash('success', 'Cập nhật thông tin tài khoản thành công.');
        } else {
            $this->setFlash('errors', ['Cập nhật thông tin thất bại. Vui lòng thử lại.']);
        }

        $this->redirect('/pharmacy/public/user/edit');
    }

    public function changePassword(): void
    {
        Auth::requireLogin();

        $user = $this->getCurrentUser();

        $errors = $this->getFlash('errors', []);
        $success = $this->getFlash('success', '');

        $this->render('user/changePassword', [
            'user' => $user,
            'errors' => $errors,
            'success' => $success
        ]);
    }

    public function updatePassword(): void
    {
        Auth::requireLogin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/pharmacy/public/user/changePassword');
        }

        $currentUser = $this->getCurrentUser();

        if (!$currentUser || !isset($currentUser['id'])) {
            $this->setFlash('errors', ['Không tìm thấy tài khoản người dùng.']);
            $this->redirect('/pharmacy/public/user/changePassword');
        }

        $userId = (int)$currentUser['id'];

        $currentPassword = trim($_POST['current_password'] ?? '');
        $newPassword = trim($_POST['new_password'] ?? '');
        $confirmPassword = trim($_POST['confirm_password'] ?? '');

        $errors = [];

        if ($currentPassword === '') {
            $errors[] = 'Vui lòng nhập mật khẩu hiện tại.';
        }

        if ($newPassword === '') {
            $errors[] = 'Vui lòng nhập mật khẩu mới.';
        }

        if ($confirmPassword === '') {
            $errors[] = 'Vui lòng nhập xác nhận mật khẩu mới.';
        }

        if ($newPassword !== '' && strlen($newPassword) < 8) {
            $errors[] = 'Mật khẩu mới phải có ít nhất 8 ký tự.';
        }

        if ($newPassword !== '' && !preg_match('/[A-Z]/', $newPassword)) {
            $errors[] = 'Mật khẩu mới phải có ít nhất 1 chữ in hoa.';
        }

        if ($newPassword !== '' && !preg_match('/[a-z]/', $newPassword)) {
            $errors[] = 'Mật khẩu mới phải có ít nhất 1 chữ thường.';
        }

        if ($newPassword !== '' && !preg_match('/[0-9]/', $newPassword)) {
            $errors[] = 'Mật khẩu mới phải có ít nhất 1 chữ số.';
        }

        if ($newPassword !== '' && !preg_match('/[\W_]/', $newPassword)) {
            $errors[] = 'Mật khẩu mới phải có ít nhất 1 ký tự đặc biệt.';
        }

        if ($newPassword !== $confirmPassword) {
            $errors[] = 'Xác nhận mật khẩu mới không khớp.';
        }

        $user = User::findById($userId);

        if (!$user) {
            $errors[] = 'Không tìm thấy tài khoản người dùng.';
        }

        if (empty($errors)) {
            $hashedPassword = $user['password_hash'] ?? '';

            if (!$hashedPassword || !password_verify($currentPassword, $hashedPassword)) {
                $errors[] = 'Mật khẩu hiện tại không đúng.';
            }

            if ($hashedPassword && password_verify($newPassword, $hashedPassword)) {
                $errors[] = 'Mật khẩu mới không được trùng với mật khẩu hiện tại.';
            }
        }

        if (!empty($errors)) {
            $this->setFlash('errors', $errors);
            $this->redirect('/pharmacy/public/user/changePassword');
        }

        $newHashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
        $updated = User::updatePassword($userId, $newHashedPassword);

        if ($updated) {
            $freshUser = User::findById($userId);

            if ($freshUser) {
                $this->refreshSessionUser($freshUser);
            }

            $this->setFlash('success', 'Đổi mật khẩu thành công.');
        } else {
            $this->setFlash('errors', ['Đổi mật khẩu thất bại. Vui lòng thử lại.']);
        }

        $this->redirect('/pharmacy/public/user/changePassword');
    }
}