<?php
    // changePassword.php
    // Giả sử controller đã truyền biến $user và có thể có $errors, $success

    $rawUserName = trim($user['fullname'] ?? $user['name'] ?? '');
    if ($rawUserName === '') {
        $rawUserName = 'Người dùng';
    }

    $rawUserEmail = trim($user['email'] ?? '');
    if ($rawUserEmail === '') {
        $rawUserEmail = 'Chưa có email';
    }

    $rawUserRole = trim($user['role'] ?? 'staff');

    $userName = htmlspecialchars($rawUserName);
    $userEmail = htmlspecialchars($rawUserEmail);
    $userRole = htmlspecialchars($rawUserRole);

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
        --danger:#ef4444;
        --danger-soft:#fee2e2;
        --success:#16a34a;
        --success-soft:#dcfce7;
        --warning:#f59e0b;
        --warning-soft:#fef3c7;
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

    .password-page{
        max-width:1200px;
        margin:40px auto 70px;
        padding:0 20px;
    }

    .password-layout{
        display:grid;
        grid-template-columns:0.95fr 1.25fr;
        gap:24px;
    }

    .side-card,
    .form-card,
    .tips-card{
        background:linear-gradient(180deg, rgba(255,255,255,0.86), rgba(255,255,255,0.66));
        border:1px solid rgba(255,255,255,0.55);
        border-radius:28px;
        padding:28px;
        box-shadow:var(--shadow);
        backdrop-filter:blur(18px);
        -webkit-backdrop-filter:blur(18px);
    }

    .side-card{
        height:max-content;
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

    .side-name{
        margin:0 0 10px;
        font-size:30px;
        font-weight:800;
    }

    .side-role{
        display:inline-flex;
        padding:8px 14px;
        border-radius:999px;
        font-size:13px;
        font-weight:700;
        background:rgba(34,197,94,0.12);
        color:#166534;
        margin-bottom:16px;
    }

    .side-desc{
        color:var(--muted);
        line-height:1.7;
        font-size:15px;
        margin:0 0 18px;
    }

    .side-info{
        display:grid;
        gap:12px;
        margin-top:18px;
    }

    .side-info-item{
        background:rgba(255,255,255,0.72);
        border:1px solid rgba(255,255,255,0.58);
        border-radius:18px;
        padding:14px 16px;
    }

    .side-info-item small{
        display:block;
        color:var(--muted);
        font-size:12px;
        text-transform:uppercase;
        letter-spacing:0.08em;
        margin-bottom:6px;
        font-weight:700;
    }

    .side-info-item strong{
        display:block;
        font-size:16px;
        word-break:break-word;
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
        margin:0 0 22px;
        color:var(--muted);
        line-height:1.8;
        font-size:16px;
    }

    .alert{
        border-radius:18px;
        padding:14px 16px;
        margin-bottom:18px;
        font-size:14px;
        line-height:1.65;
        border:1px solid transparent;
    }

    .alert-success{
        background:var(--success-soft);
        color:#166534;
        border-color:#bbf7d0;
    }

    .alert-error{
        background:var(--danger-soft);
        color:#991b1b;
        border-color:#fecaca;
    }

    .alert-warning{
        background:var(--warning-soft);
        color:#92400e;
        border-color:#fde68a;
    }

    .alert ul{
        margin:8px 0 0 18px;
        padding:0;
    }

    .form-grid{
        display:grid;
        grid-template-columns:1fr;
        gap:18px;
    }

    .form-group{
        display:flex;
        flex-direction:column;
        gap:8px;
    }

    .form-label{
        font-size:14px;
        font-weight:700;
        color:#0f172a;
    }

    .form-control{
        width:100%;
        border:none;
        outline:none;
        border-radius:18px;
        padding:15px 16px;
        background:rgba(255,255,255,0.78);
        border:1px solid rgba(255,255,255,0.62);
        box-shadow:inset 0 1px 2px rgba(15,23,42,0.04);
        font-size:15px;
        color:var(--text);
        transition:all 0.25s ease;
    }

    .form-control:focus{
        border-color:rgba(34,197,94,0.35);
        box-shadow:0 0 0 4px rgba(34,197,94,0.12);
        background:#fff;
    }

    .form-note{
        font-size:13px;
        color:var(--muted);
        line-height:1.6;
    }

    .password-strength{
        margin-top:8px;
        padding:12px 14px;
        background:rgba(255,255,255,0.72);
        border:1px solid rgba(255,255,255,0.58);
        border-radius:16px;
    }

    .password-strength strong{
        display:block;
        margin-bottom:6px;
        font-size:14px;
    }

    .password-strength span{
        color:var(--muted);
        font-size:13px;
        line-height:1.6;
    }

    .btn-row{
        display:flex;
        flex-wrap:wrap;
        gap:12px;
        margin-top:24px;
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
        cursor:pointer;
        border:none;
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

    .tips-card{
        margin-top:24px;
    }

    .tips-title{
        margin:0 0 12px;
        font-size:28px;
        font-weight:800;
    }

    .tips-desc{
        margin:0 0 18px;
        color:var(--muted);
        line-height:1.7;
    }

    .tips-grid{
        display:grid;
        grid-template-columns:repeat(3, 1fr);
        gap:16px;
    }

    .tip-item{
        background:rgba(255,255,255,0.72);
        border:1px solid rgba(255,255,255,0.58);
        border-radius:20px;
        padding:18px;
    }

    .tip-item strong{
        display:block;
        margin-bottom:8px;
        font-size:16px;
    }

    .tip-item span{
        color:var(--muted);
        font-size:14px;
        line-height:1.6;
    }

    @media (max-width: 992px){
        .password-layout{
            grid-template-columns:1fr;
        }

        .tips-grid{
            grid-template-columns:1fr;
        }

        .page-title{
            font-size:32px;
        }
    }

    @media (max-width: 768px){
        .password-page{
            margin:24px auto 50px;
            padding:0 14px;
        }

        .side-card,
        .form-card,
        .tips-card{
            padding:20px;
            border-radius:22px;
        }

        .btn-row{
            flex-direction:column;
        }

        .btn-main,
        .btn-soft{
            width:100%;
        }
    }
</style>

<div class="password-page">
    <div class="password-layout">
        <div class="side-card">
            <div class="avatar"><?= $avatarLetter ?></div>
            <h2 class="side-name"><?= $userName ?></h2>
            <div class="side-role">🌿 Vai trò: <?= $userRole ?></div>
            <p class="side-desc">
                Tại đây bạn có thể thay đổi mật khẩu đăng nhập để tăng cường bảo mật
                cho tài khoản của mình trong hệ thống quản lý nhà thuốc.
            </p>

            <div class="side-info">
                <div class="side-info-item">
                    <small>Người dùng</small>
                    <strong><?= $userName ?></strong>
                </div>

                <div class="side-info-item">
                    <small>Email</small>
                    <strong><?= $userEmail ?></strong>
                </div>

                <div class="side-info-item">
                    <small>Khuyến nghị</small>
                    <strong>Đổi mật khẩu định kỳ để tăng bảo mật</strong>
                </div>
            </div>
        </div>

        <div class="form-card">
            <div class="mini-badge">🔒 Đổi mật khẩu</div>
            <h1 class="page-title">Cập nhật mật khẩu cho <?= $userName ?></h1>
            <p class="page-desc">
                Vui lòng nhập đúng mật khẩu hiện tại và đặt mật khẩu mới đủ mạnh để
                đảm bảo an toàn cho tài khoản của bạn.
            </p>

            <?php if (!empty($success)): ?>
                <div class="alert alert-success">
                    <?= htmlspecialchars($success) ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($errors) && is_array($errors)): ?>
                <div class="alert alert-error">
                    <strong>Không thể đổi mật khẩu:</strong>
                    <ul>
                        <?php foreach ($errors as $error): ?>
                            <li><?= htmlspecialchars($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <div class="alert alert-warning">
                Hãy sử dụng mật khẩu có ít nhất 8 ký tự, bao gồm chữ hoa, chữ thường,
                số và ký tự đặc biệt để tăng mức độ an toàn.
            </div>

            <form action="/pharmacy/public/user/updatePassword" method="POST">
                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label">Mật khẩu hiện tại</label>
                        <input
                            type="password"
                            name="current_password"
                            class="form-control"
                            placeholder="Nhập mật khẩu hiện tại"
                            required
                        >
                        <div class="form-note">
                            Đây là mật khẩu bạn đang dùng để đăng nhập vào hệ thống.
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Mật khẩu mới</label>
                        <input
                            type="password"
                            name="new_password"
                            class="form-control"
                            placeholder="Nhập mật khẩu mới"
                            required
                        >
                        <div class="form-note">
                            Mật khẩu mới nên đủ mạnh và không trùng với mật khẩu cũ.
                        </div>

                        <div class="password-strength">
                            <strong>Gợi ý mật khẩu mạnh</strong>
                            <span>
                                Nên kết hợp chữ in hoa, chữ thường, số và ký tự đặc biệt.
                                Ví dụ: ít nhất 8-12 ký tự và không dùng thông tin dễ đoán.
                            </span>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Xác nhận mật khẩu mới</label>
                        <input
                            type="password"
                            name="confirm_password"
                            class="form-control"
                            placeholder="Nhập lại mật khẩu mới"
                            required
                        >
                        <div class="form-note">
                            Nhập lại chính xác mật khẩu mới để xác nhận thay đổi.
                        </div>
                    </div>
                </div>

                <div class="btn-row">
                    <button type="submit" class="btn-main">🔐 Lưu mật khẩu mới</button>
                    <a href="/pharmacy/public/user/profile" class="btn-soft">👤 Xem hồ sơ</a>
                    <a href="/pharmacy/public/user/index" class="btn-soft">← Quay lại trang user</a>
                </div>
            </form>
        </div>
    </div>

    <div class="tips-card">
        <h3 class="tips-title">Mẹo bảo mật tài khoản</h3>
        <p class="tips-desc">
            Một mật khẩu mạnh sẽ giúp hạn chế rủi ro truy cập trái phép và bảo vệ dữ liệu cá nhân của bạn tốt hơn.
        </p>

        <div class="tips-grid">
            <div class="tip-item">
                <strong>Không dùng mật khẩu cũ</strong>
                <span>Hãy đặt mật khẩu mới khác với mật khẩu trước đó để tránh rủi ro bảo mật.</span>
            </div>

            <div class="tip-item">
                <strong>Không chia sẻ mật khẩu</strong>
                <span>Không cung cấp mật khẩu cho người khác, kể cả khi họ là người quen hoặc đồng nghiệp.</span>
            </div>

            <div class="tip-item">
                <strong>Đổi mật khẩu định kỳ</strong>
                <span>Nên thay đổi mật khẩu sau một thời gian sử dụng để tăng mức độ an toàn cho tài khoản.</span>
            </div>
        </div>
    </div>
</div>