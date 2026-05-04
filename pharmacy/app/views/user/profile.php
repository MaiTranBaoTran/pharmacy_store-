<?php
    $rawUserName = trim($user['name'] ?? $user['fullname'] ?? '');
    if ($rawUserName === '') {
        $rawUserName = 'Người dùng';
    }

    $rawUserEmail = trim($user['email'] ?? '');
    if ($rawUserEmail === '') {
        $rawUserEmail = 'Chưa có email';
    }

    $rawUserRole = trim($user['role'] ?? '');
    if ($rawUserRole === '') {
        $rawUserRole = 'staff';
    }

    $rawPhone = trim($user['phone'] ?? '');
    if ($rawPhone === '') {
        $rawPhone = 'Chưa cập nhật';
    }

    $rawAddress = trim($user['address'] ?? '');
    if ($rawAddress === '') {
        $rawAddress = 'Chưa cập nhật';
    }

    $userName = htmlspecialchars($rawUserName);
    $userEmail = htmlspecialchars($rawUserEmail);
    $userRole = htmlspecialchars($rawUserRole);
    $userPhone = htmlspecialchars($rawPhone);
    $userAddress = htmlspecialchars($rawAddress);

    $firstChar = mb_substr($rawUserName, 0, 1, 'UTF-8');
    $avatarLetter = htmlspecialchars(mb_strtoupper($firstChar, 'UTF-8'));
?>

<style>
    :root{
        --primary:#22c55e;
        --primary-dark:#16a34a;
        --bg1:#f0fdf4;
        --bg2:#ecfeff;
        --text:#0f172a;
        --muted:#64748b;
        --border:rgba(255,255,255,0.45);
        --shadow:0 20px 50px rgba(15, 23, 42, 0.12);
        --glow:0 0 30px rgba(34, 197, 94, 0.20);
    }

    *{
        box-sizing:border-box;
        font-family:"Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
    }

    body{
        margin:0;
        color:var(--text);
        background:
            radial-gradient(circle at top left, rgba(110, 231, 183, 0.35), transparent 28%),
            radial-gradient(circle at top right, rgba(34, 197, 94, 0.22), transparent 22%),
            linear-gradient(135deg, var(--bg1), var(--bg2));
        min-height:100vh;
    }

    .profile-page{
        max-width:1200px;
        margin:40px auto 70px;
        padding:0 20px;
    }

    .profile-hero{
        display:grid;
        grid-template-columns:0.95fr 1.25fr;
        gap:24px;
        background:linear-gradient(135deg, rgba(255,255,255,0.78), rgba(255,255,255,0.58));
        border:1px solid var(--border);
        border-radius:30px;
        padding:30px;
        box-shadow:var(--shadow);
        backdrop-filter:blur(18px);
        -webkit-backdrop-filter:blur(18px);
        margin-bottom:24px;
    }

    .profile-side{
        background:linear-gradient(180deg, rgba(255,255,255,0.9), rgba(255,255,255,0.68));
        border:1px solid rgba(255,255,255,0.55);
        border-radius:26px;
        padding:26px;
        box-shadow:var(--shadow);
    }

    .avatar{
        width:96px;
        height:96px;
        border-radius:50%;
        display:flex;
        align-items:center;
        justify-content:center;
        background:linear-gradient(135deg, #22c55e, #86efac);
        color:#fff;
        font-size:36px;
        font-weight:800;
        box-shadow:0 14px 28px rgba(34,197,94,0.24);
        margin-bottom:18px;
    }

    .profile-name{
        margin:0 0 10px;
        font-size:30px;
        font-weight:800;
    }

    .profile-role{
        display:inline-flex;
        padding:8px 14px;
        border-radius:999px;
        font-size:13px;
        font-weight:700;
        background:rgba(34,197,94,0.12);
        color:#166534;
        margin-bottom:16px;
    }

    .profile-note{
        color:var(--muted);
        line-height:1.7;
        font-size:15px;
        margin:0 0 22px;
    }

    .action-group{
        display:flex;
        flex-wrap:wrap;
        gap:12px;
    }

    .btn-main,
    .btn-soft{
        text-decoration:none;
        display:inline-flex;
        align-items:center;
        justify-content:center;
        padding:13px 18px;
        border-radius:14px;
        font-weight:700;
        transition:all 0.25s ease;
    }

    .btn-main{
        color:#fff;
        background:linear-gradient(135deg, var(--primary), var(--primary-dark));
        box-shadow:0 14px 28px rgba(34,197,94,0.24);
    }

    .btn-soft{
        color:#166534;
        background:rgba(255,255,255,0.78);
        border:1px solid rgba(34,197,94,0.16);
    }

    .btn-main:hover,
    .btn-soft:hover{
        transform:translateY(-2px);
    }

    .profile-main{
        background:linear-gradient(180deg, rgba(255,255,255,0.86), rgba(255,255,255,0.66));
        border:1px solid rgba(255,255,255,0.55);
        border-radius:26px;
        padding:26px;
        box-shadow:var(--shadow);
    }

    .mini-badge{
        display:inline-flex;
        align-items:center;
        gap:8px;
        padding:8px 14px;
        border-radius:999px;
        background:rgba(34,197,94,0.12);
        color:#166534;
        font-size:13px;
        font-weight:700;
        margin-bottom:14px;
        box-shadow:var(--glow);
    }

    .page-title{
        margin:0 0 10px;
        font-size:40px;
        font-weight:800;
        line-height:1.15;
    }

    .page-desc{
        margin:0;
        color:var(--muted);
        line-height:1.8;
        font-size:16px;
    }

    .detail-grid{
        display:grid;
        grid-template-columns:repeat(2, 1fr);
        gap:20px;
        margin-top:24px;
    }

    .detail-card{
        background:rgba(255,255,255,0.72);
        border:1px solid rgba(255,255,255,0.58);
        border-radius:22px;
        padding:22px;
        box-shadow:0 16px 34px rgba(15,23,42,0.06);
        transition:all 0.25s ease;
    }

    .detail-card:hover{
        transform:translateY(-4px);
        box-shadow:0 20px 40px rgba(15,23,42,0.10);
    }

    .detail-icon{
        width:52px;
        height:52px;
        border-radius:16px;
        display:flex;
        align-items:center;
        justify-content:center;
        font-size:24px;
        background:linear-gradient(135deg, rgba(34,197,94,0.16), rgba(110,231,183,0.22));
        margin-bottom:14px;
        box-shadow:var(--glow);
    }

    .detail-label{
        font-size:13px;
        color:var(--muted);
        font-weight:700;
        text-transform:uppercase;
        letter-spacing:0.08em;
        margin-bottom:8px;
    }

    .detail-value{
        font-size:26px;
        font-weight:800;
        line-height:1.3;
        word-break:break-word;
    }

    .detail-sub{
        margin-top:8px;
        color:var(--muted);
        line-height:1.65;
        font-size:14px;
    }

    .bottom-panel{
        margin-top:24px;
        background:linear-gradient(180deg, rgba(255,255,255,0.82), rgba(255,255,255,0.64));
        border:1px solid rgba(255,255,255,0.5);
        border-radius:26px;
        padding:26px;
        box-shadow:var(--shadow);
    }

    .bottom-title{
        margin:0 0 12px;
        font-size:28px;
        font-weight:800;
    }

    .bottom-desc{
        margin:0 0 18px;
        color:var(--muted);
        line-height:1.7;
    }

    .quick-list{
        display:grid;
        grid-template-columns:repeat(3, 1fr);
        gap:16px;
    }

    .quick-item{
        background:rgba(255,255,255,0.72);
        border:1px solid rgba(255,255,255,0.58);
        border-radius:20px;
        padding:18px;
    }

    .quick-item strong{
        display:block;
        margin-bottom:6px;
        font-size:16px;
    }

    .quick-item span{
        color:var(--muted);
        font-size:14px;
        line-height:1.6;
    }

    @media (max-width: 992px){
        .profile-hero{
            grid-template-columns:1fr;
        }

        .detail-grid,
        .quick-list{
            grid-template-columns:1fr;
        }

        .page-title{
            font-size:32px;
        }
    }

    @media (max-width: 768px){
        .profile-page{
            margin:24px auto 50px;
            padding:0 14px;
        }

        .profile-hero,
        .profile-side,
        .profile-main,
        .bottom-panel{
            padding:20px;
            border-radius:22px;
        }

        .action-group{
            flex-direction:column;
        }

        .btn-main,
        .btn-soft{
            width:100%;
        }

        .detail-value{
            font-size:22px;
        }
    }
</style>

<div class="profile-page">
    <div class="profile-hero">
        <div class="profile-side">
            <div class="avatar"><?= $avatarLetter ?></div>
            <h2 class="profile-name"><?= $userName ?></h2>
            <div class="profile-role">🌿 Vai trò: <?= $userRole ?></div>
            <p class="profile-note">
                Đây là trang hồ sơ cá nhân của bạn. Bạn có thể kiểm tra nhanh thông tin
                tài khoản và chuyển sang cập nhật hồ sơ hoặc đổi mật khẩu khi cần.
            </p>

            <div class="action-group">
                <a href="/pharmacy/public/user/edit" class="btn-main">✏️ Chỉnh sửa hồ sơ</a>
                <a href="/pharmacy/public/user/changePassword" class="btn-soft">🔒 Đổi mật khẩu</a>
            </div>
        </div>

        <div class="profile-main">
            <div class="mini-badge">👤 Hồ sơ cá nhân</div>
            <h1 class="page-title">Thông tin tài khoản của <?= $userName ?></h1>
            <p class="page-desc">
                Quản lý các thông tin cơ bản được sử dụng trong hệ thống nhà thuốc.
                Các dữ liệu bên dưới giúp nhận diện tài khoản và hỗ trợ đăng nhập,
                phân quyền cũng như liên hệ khi cần thiết.
            </p>

            <div class="detail-grid">
                <div class="detail-card">
                    <div class="detail-icon">🪪</div>
                    <div class="detail-label">Họ tên</div>
                    <div class="detail-value"><?= $userName ?></div>
                    <div class="detail-sub">Tên hiển thị chính thức của tài khoản trong hệ thống.</div>
                </div>

                <div class="detail-card">
                    <div class="detail-icon">📧</div>
                    <div class="detail-label">Email</div>
                    <div class="detail-value"><?= $userEmail ?></div>
                    <div class="detail-sub">Địa chỉ email dùng để đăng nhập hoặc nhận thông báo.</div>
                </div>

                <div class="detail-card">
                    <div class="detail-icon">🛡️</div>
                    <div class="detail-label">Vai trò</div>
                    <div class="detail-value"><?= $userRole ?></div>
                    <div class="detail-sub">Quyền truy cập hiện tại của bạn trong hệ thống quản lý.</div>
                </div>

                <div class="detail-card">
                    <div class="detail-icon">📱</div>
                    <div class="detail-label">Số điện thoại</div>
                    <div class="detail-value"><?= $userPhone ?></div>
                    <div class="detail-sub">Thông tin liên hệ cá nhân khi cần xác minh hoặc hỗ trợ.</div>
                </div>

                <div class="detail-card">
                    <div class="detail-icon">📍</div>
                    <div class="detail-label">Địa chỉ</div>
                    <div class="detail-value"><?= $userAddress ?></div>
                    <div class="detail-sub">Thông tin địa chỉ của người dùng trong hệ thống.</div>
                </div>
            </div>
        </div>
    </div>

    <div class="bottom-panel">
        <h3 class="bottom-title">Tác vụ nhanh</h3>
        <p class="bottom-desc">
            Bạn có thể tiếp tục thao tác với tài khoản của mình thông qua các chức năng bên dưới.
        </p>

        <div class="quick-list">
            <div class="quick-item">
                <strong>Chỉnh sửa hồ sơ</strong>
                <span>Cập nhật họ tên, email, số điện thoại hoặc địa chỉ cá nhân.</span>
            </div>

            <div class="quick-item">
                <strong>Đổi mật khẩu</strong>
                <span>Tăng bảo mật bằng cách thay đổi mật khẩu đăng nhập định kỳ.</span>
            </div>

            <div class="quick-item">
                <strong>Quay về trang user</strong>
                <span>Trở lại khu vực người dùng để tiếp tục bán thuốc hoặc xem giỏ hàng.</span>
            </div>
        </div>

        <div class="action-group" style="margin-top:20px;">
            <a href="/pharmacy/public/user/edit" class="btn-main">Cập nhật tài khoản</a>
            <a href="/pharmacy/public/user/index" class="btn-soft">← Về trang user</a>
        </div>
    </div>
</div>