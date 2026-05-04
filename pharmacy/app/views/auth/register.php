<?php
$error = $error ?? null;
$success = $success ?? null;
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng ký - Pharmacy Manager</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            background: #d9edd8;
        }

        .page {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }

        .register-card {
            width: 100%;
            max-width: 1120px;
            min-height: 610px;
            background: #fff;
            border-radius: 18px;
            overflow: hidden;
            display: grid;
            grid-template-columns: 1fr 1fr;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        }

        .left-panel {
            background: linear-gradient(180deg, #a8d5a2 0%, #74c476 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px;
        }

        .left-panel img {
            max-width: 85%;
            height: auto;
            object-fit: contain;
        }

        .right-panel {
            padding: 42px 34px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #ffffff;
        }

        .register-box {
            width: 100%;
            max-width: 500px;
        }

        .title {
            text-align: center;
            color: #2e7d32;
            font-size: 42px;
            font-weight: 700;
            margin: 0 0 10px;
        }

        .subtitle {
            text-align: center;
            color: #7c8a97;
            font-size: 18px;
            margin-bottom: 28px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-label {
            display: block;
            color: #2e7d32;
            font-weight: 600;
            margin-bottom: 8px;
            font-size: 18px;
        }

        .required {
            color: #e53935;
        }

        .form-control {
            width: 100%;
            height: 54px;
            border: 1px solid #b9d8b7;
            border-radius: 8px;
            padding: 0 16px;
            font-size: 18px;
            outline: none;
            background: #f8fbf7;
        }

        .form-control:focus {
            border-color: #43a047;
            background: #fff;
            box-shadow: 0 0 0 3px rgba(67, 160, 71, 0.12);
        }

        .password-wrap {
            position: relative;
        }

        .toggle-password {
            position: absolute;
            right: 12px;
            top: 42px;
            border: none;
            background: transparent;
            cursor: pointer;
            font-size: 18px;
        }

        .password-note {
            margin-top: 8px;
            font-size: 14px;
            color: #5f6b76;
            line-height: 1.5;
        }

        .btn-register {
            width: 100%;
            height: 56px;
            border: none;
            border-radius: 8px;
            background: #2e7d32;
            color: #fff;
            font-size: 22px;
            font-weight: 700;
            cursor: pointer;
            margin-top: 10px;
            transition: 0.2s;
        }

        .btn-register:hover {
            background: #256a29;
        }

        .login-text {
            margin-top: 18px;
            font-size: 16px;
            color: #333;
        }

        .login-text a {
            color: #2e7d32;
            font-weight: 700;
            text-decoration: none;
        }

        .login-text a:hover {
            text-decoration: underline;
        }

        .error-box {
            background: #ffebee;
            color: #c62828;
            border: 1px solid #ef9a9a;
            padding: 12px 14px;
            border-radius: 8px;
            margin-bottom: 18px;
            font-size: 16px;
        }

        .success-box {
            background: #e8f5e9;
            color: #2e7d32;
            border: 1px solid #a5d6a7;
            padding: 12px 14px;
            border-radius: 8px;
            margin-bottom: 18px;
            font-size: 16px;
        }

        @media (max-width: 900px) {
            .register-card {
                grid-template-columns: 1fr;
            }

            .left-panel {
                min-height: 260px;
            }

            .title {
                font-size: 34px;
            }
        }
    </style>
</head>
<body>
    <div class="page">
        <div class="register-card">
            <div class="left-panel">
                <img src="/pharmacy/public/images/đăngnhập.jpg" alt="Register Illustration">
            </div>

            <div class="right-panel">
                <div class="register-box">
                    <h1 class="title">Đăng ký</h1>
                    <div class="subtitle">Tạo tài khoản để sử dụng hệ thống</div>

                    <?php if (!empty($error)): ?>
                        <div class="error-box">
                            <?= htmlspecialchars($error) ?>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($success)): ?>
                        <div class="success-box">
                            <?= htmlspecialchars($success) ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="">
                        <div class="form-group">
                            <label class="form-label">Tên <span class="required">*</span></label>
                            <input
                                type="text"
                                name="name"
                                class="form-control"
                                placeholder="Nhập họ và tên"
                                value="<?= htmlspecialchars($_POST['name'] ?? '') ?>"
                                required
                            >
                        </div>

                        <div class="form-group">
                            <label class="form-label">Email <span class="required">*</span></label>
                            <input
                                type="email"
                                name="email"
                                class="form-control"
                                placeholder="Nhập email"
                                value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                                required
                            >
                        </div>

                        <div class="form-group password-wrap">
                            <label class="form-label">Mật khẩu <span class="required">*</span></label>
                            <input
                                type="password"
                                name="password"
                                id="password"
                                class="form-control"
                                placeholder="Nhập mật khẩu"
                                required
                                pattern="^(?=.*[A-Z])(?=.*[0-9])(?=.*[^A-Za-z0-9]).{8,}$"
                                title="Mật khẩu phải có ít nhất 8 ký tự, gồm 1 chữ in hoa, 1 số và 1 ký tự đặc biệt"
                            >
                            <button type="button" class="toggle-password" onclick="togglePassword('password')">👁</button>
                            <div class="password-note">
                                Mật khẩu phải có ít nhất 8 ký tự, gồm 1 chữ in hoa, 1 số và 1 ký tự đặc biệt.
                            </div>
                        </div>

                        <div class="form-group password-wrap">
                            <label class="form-label">Xác nhận mật khẩu <span class="required">*</span></label>
                            <input
                                type="password"
                                name="confirm_password"
                                id="confirm_password"
                                class="form-control"
                                placeholder="Nhập lại mật khẩu"
                                required
                            >
                            <button type="button" class="toggle-password" onclick="togglePassword('confirm_password')">👁</button>
                        </div>

                        <button type="submit" class="btn-register">Đăng ký</button>
                    </form>

                    <div class="login-text">
                        Đã có tài khoản?
                        <a href="/pharmacy/public/auth/login">Đăng nhập ngay</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function togglePassword(inputId) {
            const input = document.getElementById(inputId);
            input.type = input.type === 'password' ? 'text' : 'password';
        }
    </script>
</body>
</html>