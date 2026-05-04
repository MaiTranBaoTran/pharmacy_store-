<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$user = $_SESSION['user'] ?? null;
$userName = $user['name'] ?? 'Admin';
$cartCount = count($_SESSION['cart'] ?? []);

$currentPath = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

function isActiveMenu($path, $keyword)
{
    return strpos($path, $keyword) !== false ? 'active' : '';
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($title ?? 'Pharmacy System') ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
    :root {
        --green-1: #34d399;
        --green-2: #16a34a;
        --green-3: #22c55e;
        --bg: #f3f6fb;
        --text: #0f172a;
        --muted: #64748b;
        --white: #ffffff;
        --border: #e2e8f0;
        --shadow: 0 10px 30px rgba(15, 23, 42, 0.08);
        --radius: 22px;
        --content-width: 1500px;
        --badge-bg: #ff4d6d;
    }

    * {
        box-sizing: border-box;
    }

    body {
        margin: 0;
        font-family: "Segoe UI", Arial, sans-serif;
        background: var(--bg);
        color: var(--text);
        overflow-x: hidden;
    }

    .app-shell {
        min-height: 100vh;
    }

    .topbar {
        background: linear-gradient(135deg, var(--green-1), var(--green-2));
        color: #fff;
        padding: 18px 30px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        box-shadow: 0 8px 24px rgba(34, 197, 94, 0.18);
        position: relative;
    }

    .brand {
        display: flex;
        align-items: center;
        gap: 16px;
        font-size: 28px;
        font-weight: 900;
        letter-spacing: -0.5px;
    }

    .brand-badge {
        width: 58px;
        height: 58px;
        border-radius: 18px;
        background: rgba(255,255,255,0.18);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 26px;
        backdrop-filter: blur(8px);
        flex-shrink: 0;
    }

    .header-right {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .welcome-box {
        font-size: 20px;
        font-weight: 700;
        white-space: nowrap;
    }

    .welcome-box b {
        font-weight: 900;
    }

    .menu-toggle {
        display: none;
        width: 46px;
        height: 46px;
        border: none;
        border-radius: 14px;
        background: rgba(255,255,255,0.18);
        color: #fff;
        font-size: 20px;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: 0.2s ease;
    }

    .menu-toggle:hover {
        background: rgba(255,255,255,0.28);
    }

    .navbar-custom {
        background: #25b057;
        padding: 14px 30px;
        display: flex;
        flex-wrap: nowrap;
        gap: 10px;
        align-items: center;
        overflow-x: auto;
        overflow-y: hidden;
        scrollbar-width: thin;
        box-shadow: inset 0 1px 0 rgba(255,255,255,0.08);
    }

    .navbar-custom a {
        color: #fff;
        text-decoration: none;
        font-weight: 700;
        font-size: 17px;
        padding: 14px 18px;
        border-radius: 16px;
        display: inline-flex;
        align-items: center;
        gap: 10px;
        transition: 0.2s ease;
        white-space: nowrap;
        flex: 0 0 auto;
        position: relative;
    }

    .navbar-custom a:hover,
    .navbar-custom a.active {
        background: rgba(255,255,255,0.16);
        color: #fff;
    }

    .cart-link {
        position: relative;
    }

    .cart-badge {
        min-width: 22px;
        height: 22px;
        padding: 0 6px;
        border-radius: 999px;
        background: var(--badge-bg);
        color: #fff;
        font-size: 12px;
        font-weight: 800;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        line-height: 1;
        box-shadow: 0 4px 10px rgba(0,0,0,0.18);
    }

    .container-custom {
        padding: 28px;
    }

    .page-card {
        width: min(var(--content-width), 100%);
        margin: 0 auto;
        background: rgba(255,255,255,0.58);
        border: 1px solid rgba(226,232,240,0.95);
        border-radius: 30px;
        padding: 28px;
        box-shadow: var(--shadow);
        min-height: 300px;
        overflow-x: auto;
    }

    .alert {
        border-radius: 16px;
    }

    footer {
        margin-top: 24px;
        padding: 24px 16px 30px;
        text-align: center;
        font-size: 14px;
        color: #64748b;
    }

    footer p {
        margin-bottom: 6px;
    }

    @media (max-width: 992px) {
        .topbar {
            padding: 16px 18px;
            flex-wrap: wrap;
        }

        .brand {
            font-size: 24px;
        }

        .brand-badge {
            width: 50px;
            height: 50px;
            font-size: 22px;
            border-radius: 14px;
        }

        .welcome-box {
            font-size: 17px;
        }

        .navbar-custom {
            padding: 12px 16px;
        }

        .container-custom {
            padding: 16px;
        }

        .page-card {
            padding: 18px;
            border-radius: 22px;
        }
    }

    @media (max-width: 768px) {
        .menu-toggle {
            display: inline-flex;
        }

        .topbar {
            padding: 14px 16px;
        }

        .brand {
            font-size: 22px;
            gap: 12px;
        }

        .welcome-box {
            font-size: 16px;
            white-space: normal;
        }

        .header-right {
            margin-left: auto;
        }

        .navbar-custom {
            display: none;
            flex-direction: column;
            align-items: stretch;
            gap: 8px;
            padding: 12px;
            overflow: hidden;
        }

        .navbar-custom.mobile-open {
            display: flex;
        }

        .navbar-custom a {
            width: 100%;
            justify-content: space-between;
            font-size: 15px;
            padding: 12px 14px;
            border-radius: 14px;
        }
    }

    @media (max-width: 576px) {
        .topbar {
            padding: 12px;
        }

        .brand {
            font-size: 20px;
        }

        .brand-badge {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            font-size: 20px;
        }

        .welcome-box {
            font-size: 14px;
            max-width: 140px;
            text-align: right;
        }

        .menu-toggle {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            font-size: 18px;
        }

        .container-custom {
            padding: 12px;
        }

        .page-card {
            padding: 14px;
            border-radius: 18px;
        }

        footer {
            font-size: 13px;
            padding: 16px;
        }
    }
</style>
</head>
<body>

<div class="app-shell">
    <header class="topbar">
        <div class="brand">
            <div class="brand-badge">
                <i class="fa-solid fa-prescription-bottle-medical"></i>
            </div>
            <div>Pharmacy Manager</div>
        </div>

        <div class="header-right">
            <div class="welcome-box">
                Xin chào <b><?= htmlspecialchars($userName) ?></b>
            </div>

            <button class="menu-toggle" id="menuToggle" aria-label="Mở menu">
                <i class="fa-solid fa-bars"></i>
            </button>
        </div>
    </header>

    <nav class="navbar-custom" id="mobileMenu">
        <a class="<?= isActiveMenu($currentPath, '/dashboard/') ?>" href="/pharmacy/public/dashboard/index">
            <i class="fa-solid fa-chart-pie"></i> Dashboard
        </a>

        <a class="<?= isActiveMenu($currentPath, '/medicine/') ?>" href="/pharmacy/public/medicine/index">
            <i class="fa-solid fa-capsules"></i> Danh sách thuốc
        </a>

        <a class="<?= isActiveMenu($currentPath, '/inventory/') || isActiveMenu($currentPath, '/batch/index') ?>" href="/pharmacy/public/inventory/index">
            <i class="fa-solid fa-boxes-stacked"></i> Tồn kho
        </a>

        <a class="<?= isActiveMenu($currentPath, '/batch/create') ?>" href="/pharmacy/public/batch/create">
            <i class="fa-solid fa-circle-plus"></i> Nhập lô thuốc
        </a>

        <a class="<?= isActiveMenu($currentPath, '/sale/index') ?>" href="/pharmacy/public/sale/index">
            <i class="fa-solid fa-file-invoice"></i> Danh sách đơn bán
        </a>

        <a class="<?= isActiveMenu($currentPath, '/sale/create') ?>" href="/pharmacy/public/sale/create">
            <i class="fa-solid fa-sack-dollar"></i> Bán thuốc
        </a>

        <a class="<?= isActiveMenu($currentPath, '/alert/') ?>" href="/pharmacy/public/alert/expiring">
            <i class="fa-solid fa-triangle-exclamation"></i> Cảnh báo hết hạn
        </a>

        <a class="cart-link <?= isActiveMenu($currentPath, '/cart/') ?>" href="/pharmacy/public/cart/index">
            <i class="fa-solid fa-cart-shopping"></i> Giỏ hàng
            <span class="cart-badge"><?= $cartCount ?></span>
        </a>

        <a class="<?= isActiveMenu($currentPath, '/account/') ?>" href="/pharmacy/public/account/index">
            <i class="fa-solid fa-users-gear"></i> Quản lý tài khoản
        </a>

        <a href="/pharmacy/public/auth/logout">
            <i class="fa-solid fa-right-from-bracket"></i> Đăng xuất
        </a>
    </nav>

    <main class="container-custom">
        <div class="page-card">
            <?php
            if (isset($content) && is_string($content)) {
                echo $content;
            } else {
                echo '<div class="alert alert-danger">Không tìm thấy nội dung trang.</div>';
            }
            ?>
        </div>
    </main>

    <footer>
        <p>Pharmacy Management System © <?= date('Y') ?></p>
        <p>
            Sinh viên thực hiện: <b>PLUS</b> |
            Môn học: <b>Web - Xây dựng Website Quản lý Nhà thuốc</b>
        </p>
        <p>Trường Đại học Cần Thơ</p>
    </footer>
</div>

<script>
    const menuToggle = document.getElementById('menuToggle');
    const mobileMenu = document.getElementById('mobileMenu');

    if (menuToggle && mobileMenu) {
        menuToggle.addEventListener('click', function () {
            mobileMenu.classList.toggle('mobile-open');
            const icon = menuToggle.querySelector('i');

            if (mobileMenu.classList.contains('mobile-open')) {
                icon.className = 'fa-solid fa-xmark';
            } else {
                icon.className = 'fa-solid fa-bars';
            }
        });
    }
</script>

</body>
</html>