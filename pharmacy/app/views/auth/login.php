<?php
$error = $error ?? null;
$selectedRole = $_POST['role'] ?? 'khachhang';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng nhập - Pharmacy Manager</title>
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

        .login-card {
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

        .login-box {
            width: 100%;
            max-width: 500px;
        }

        .title {
            text-align: center;
            color: #2e7d32;
            font-size: 48px;
            font-weight: 700;
            margin: 0 0 10px;
        }

        .subtitle {
            text-align: center;
            color: #7c8a97;
            font-size: 20px;
            margin-bottom: 28px;
        }

        .switch-role {
            display: flex;
            width: 100%;
            border-radius: 8px;
            overflow: hidden;
            margin-bottom: 28px;
            border: 1px solid #b7d7b4;
        }

        .switch-role .tab {
            flex: 1;
            padding: 14px 10px;
            text-align: center;
            font-weight: 600;
            background: #eef5ea;
            color: #2e7d32;
            cursor: pointer;
            transition: all 0.2s ease;
            user-select: none;
        }

        .switch-role .tab:hover {
            background: #dfeedd;
        }

        .switch-role .tab.active {
            background: #43a047;
            color: #fff;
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
            margin-bottom: 44px;
        }

        .toggle-password {
            position: absolute;
            left: 10px;
            bottom: -24px;
            border: 1px solid #aaa;
            background: #fff;
            cursor: pointer;
            border-radius: 4px;
            width: 34px;
            height: 30px;
        }

        .btn-login {
            width: 100%;
            height: 56px;
            border: none;
            border-radius: 8px;
            background: #2e7d32;
            color: #fff;
            font-size: 22px;
            font-weight: 700;
            cursor: pointer;
            margin-top: 8px;
            transition: 0.2s;
        }

        .btn-login:hover {
            background: #256a29;
        }

        .register-text {
            margin-top: 18px;
            font-size: 16px;
            color: #333;
        }

        .register-text a {
            color: #2e7d32;
            font-weight: 700;
            text-decoration: none;
        }

        .register-text a:hover {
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

        @media (max-width: 900px) {
            .login-card {
                grid-template-columns: 1fr;
            }

            .left-panel {
                min-height: 260px;
            }

            .title {
                font-size: 36px;
            }

            .subtitle {
                font-size: 18px;
            }
        }
    </style>
</head>
<body>
    <div class="page">
        <div class="login-card">
            <div class="left-panel">
                <img src="/pharmacy/public/images/đăngnhập.jpg" alt="Ảnh đăng nhập nhà thuốc">
            </div>

            <div class="right-panel">
                <div class="login-box">
                    <h1 class="title">Đăng nhập</h1>
                    <div class="subtitle">Đăng nhập để truy cập tài khoản của bạn</div>

                    <div class="switch-role">
                        <div
                            class="tab <?= $selectedRole === 'quantri' ? 'active' : '' ?>"
                            onclick="selectRole(this, 'quantri')"
                        >
                            Quản trị
                        </div>

                        <div
                            class="tab <?= $selectedRole === 'khachhang' ? 'active' : '' ?>"
                            onclick="selectRole(this, 'khachhang')"
                        >
                            Khách hàng
                        </div>
                    </div>

                    <?php if (!empty($error)): ?>
                        <div class="error-box">
                            <?= htmlspecialchars($error) ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="">
                        <input type="hidden" name="role" id="role" value="<?= htmlspecialchars($selectedRole) ?>">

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
                            >
                            <button type="button" class="toggle-password" onclick="togglePassword()">👁</button>
                        </div>

                        <button type="submit" class="btn-login">Đăng nhập</button>

                        <div class="register-text" id="register-text" style="<?= $selectedRole === 'quantri' ? 'display:none;' : 'display:block;' ?>">
                            Chưa có tài khoản khách hàng?
                            <a href="/pharmacy/public/auth/register">Đăng ký ngay</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
    function selectRole(selectedTab, roleValue) {
        const tabs = document.querySelectorAll('.switch-role .tab');
        tabs.forEach(tab => tab.classList.remove('active'));
        selectedTab.classList.add('active');

        document.getElementById('role').value = roleValue;

        const registerText = document.getElementById('register-text');
        if (roleValue === 'quantri') {
            registerText.style.display = 'none';
        } else {
            registerText.style.display = 'block';
        }
    }

    function togglePassword() {
        const input = document.getElementById('password');
        input.type = input.type === 'password' ? 'text' : 'password';
    }
    </script>
</body>
</html>