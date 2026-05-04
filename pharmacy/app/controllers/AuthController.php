
<?php
require_once __DIR__ . '/../models/User.php';

class AuthController
{
    private function validatePassword(string $password): ?string
    {
        if (strlen($password) < 8) {
            return 'Mật khẩu phải có ít nhất 8 ký tự.';
        }

        if (!preg_match('/[A-Z]/', $password)) {
            return 'Mật khẩu phải có ít nhất 1 chữ in hoa.';
        }

        if (!preg_match('/[0-9]/', $password)) {
            return 'Mật khẩu phải có ít nhất 1 chữ số.';
        }

        if (!preg_match('/[^A-Za-z0-9]/', $password)) {
            return 'Mật khẩu phải có ít nhất 1 ký tự đặc biệt.';
        }

        return null;
    }

    public function login()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $error = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            $selectedRole = $_POST['role'] ?? 'khach hang';

            $expectedRole = $selectedRole === 'quantri' ? 'admin' : 'user';

            $user = User::findByEmail($email);

            if (!$user) {
                $error = 'Email không tồn tại.';
            } elseif (empty($user['password_hash'])) {
                $error = 'Tài khoản chưa có mật khẩu hợp lệ.';
            } elseif (!password_verify($password, $user['password_hash'])) {
                $error = 'Mật khẩu không đúng.';
            } elseif (($user['role'] ?? '') !== $expectedRole) {
                if ($expectedRole === 'admin') {
                    $error = 'Tài khoản này không có quyền đăng nhập quản trị.';
                } else {
                    $error = 'Tài khoản này không phải tài khoản nhân viên.';
                }
            } else {
                $_SESSION['user'] = $user;

                if ($user['role'] === 'admin') {
                    header('Location: /pharmacy/public/dashboard/index');
                } else {
                    header('Location: /pharmacy/public/user/index');
                }
                exit;
            }
        }

        require __DIR__ . '/../views/auth/login.php';
    }

    public function register()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $error = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['name'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            $confirmPassword = $_POST['confirm_password'] ?? '';

            if ($name === '' || $email === '' || $password === '' || $confirmPassword === '') {
                $error = 'Vui lòng nhập đầy đủ thông tin.';
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $error = 'Email không hợp lệ.';
            } elseif ($password !== $confirmPassword) {
                $error = 'Xác nhận mật khẩu không khớp.';
            } else {
                $passwordError = $this->validatePassword($password);

                if ($passwordError !== null) {
                    $error = $passwordError;
                } elseif (User::findByEmail($email)) {
                    $error = 'Email đã tồn tại.';
                } else {
                    $passwordHash = password_hash($password, PASSWORD_DEFAULT);

                    $ok = User::create([
                        'name' => $name,
                        'email' => $email,
                        'password_hash' => $passwordHash
                    ]);

                    if ($ok) {
                        header('Location: /pharmacy/public/auth/login');
                        exit;
                    } else {
                        $error = 'Đăng ký thất bại.';
                    }
                }
            }
        }

        require __DIR__ . '/../views/auth/register.php';
    }

    public function logout()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        session_destroy();
        header('Location: /pharmacy/public/auth/login');
        exit;
    }
}