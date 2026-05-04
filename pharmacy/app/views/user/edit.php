<?php
    $rawUserName = trim($user['name'] ?? '');
    if ($rawUserName === '') {
        $rawUserName = 'Người dùng';
    }

    $rawUserEmail = trim($user['email'] ?? '');
    $rawUserPhone = trim($user['phone'] ?? '');
    $rawUserAddress = trim($user['address'] ?? '');
    $rawUserRole = trim($user['role'] ?? 'staff');

    $userName = htmlspecialchars($rawUserName);
    $userEmail = htmlspecialchars($rawUserEmail);
    $userPhone = htmlspecialchars($rawUserPhone);
    $userAddress = htmlspecialchars($rawUserAddress);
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

    .edit-page{
        max-width:1200px;
        margin:40px auto 70px;
        padding:0 20px;
    }

    .edit-layout{
        display:grid;
        grid-template-columns:0.95fr 1.25fr;
        gap:24px;
    }

    .side-card,
    .form-card,
    .bottom-card{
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

    .alert ul{
        margin:8px 0 0 18px;
        padding:0;
    }

    .form-grid{
        display:grid;
        grid-template-columns:repeat(2, 1fr);
        gap:20px;
    }

    .form-group{
        display:flex;
        flex-direction:column;
        gap:8px;
    }

    .form-group.full{
        grid-column:1 / -1;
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

    .bottom-card{
        margin-top:24px;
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
        .edit-layout{
            grid-template-columns:1fr;
        }

        .form-grid,
        .tips-grid{
            grid-template-columns:1fr;
        }

        .page-title{
            font-size:32px;
        }
    }

    @media (max-width: 768px){
        .edit-page{
            margin:24px auto 50px;
            padding:0 14px;
        }

        .side-card,
        .form-card,
        .bottom-card{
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

<div class="edit-page">
    <div class="edit-layout">
        <div class="side-card">
            <div class="avatar"><?= $avatarLetter ?></div>
            <h2 class="side-name"><?= $userName ?></h2>
            <div class="side-role">🌿 Vai trò: <?= $userRole ?></div>
            <p class="side-desc">
                Cập nhật thông tin cá nhân để hồ sơ của bạn luôn chính xác và đầy đủ
                trong hệ thống quản lý nhà thuốc.
            </p>

            <div class="side-info">
                <div class="side-info-item">
                    <small>Email hiện tại</small>
                    <strong><?= $userEmail !== '' ? $userEmail : 'Chưa cập nhật' ?></strong>
                </div>

                <div class="side-info-item">
                    <small>Số điện thoại</small>
                    <strong><?= $userPhone !== '' ? $userPhone : 'Chưa cập nhật' ?></strong>
                </div>

                <div class="side-info-item">
                    <small>Địa chỉ</small>
                    <strong><?= $userAddress !== '' ? $userAddress : 'Chưa cập nhật' ?></strong>
                </div>
            </div>
        </div>

        <div class="form-card">
            <div class="mini-badge">✏️ Cập nhật tài khoản</div>
            <h1 class="page-title">Chỉnh sửa hồ sơ của <?= $userName ?></h1>
            <p class="page-desc">
                Bạn có thể cập nhật họ tên, email, số điện thoại và địa chỉ cá nhân
                tại đây. Sau khi lưu, thông tin mới sẽ được áp dụng cho tài khoản của bạn.
            </p>

            <?php if (!empty($success)): ?>
                <div class="alert alert-success">
                    <?= htmlspecialchars($success) ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($errors) && is_array($errors)): ?>
                <div class="alert alert-error">
                    <strong>Vui lòng kiểm tra lại thông tin:</strong>
                    <ul>
                        <?php foreach ($errors as $error): ?>
                            <li><?= htmlspecialchars($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form action="/pharmacy/public/user/update" method="POST">
                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label">Họ và tên</label>
                        <input
                            type="text"
                            name="name"
                            class="form-control"
                            value="<?= $userName ?>"
                            placeholder="Nhập họ và tên"
                            required
                        >
                        <div class="form-note">Tên hiển thị chính thức của bạn trong hệ thống.</div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Email</label>
                        <input
                            type="email"
                            name="email"
                            class="form-control"
                            value="<?= $userEmail ?>"
                            placeholder="Nhập email"
                            required
                        >
                        <div class="form-note">Email dùng để đăng nhập hoặc nhận thông báo khi cần.</div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Số điện thoại</label>
                        <input
                            type="text"
                            name="phone"
                            class="form-control"
                            value="<?= $userPhone ?>"
                            placeholder="Nhập số điện thoại"
                        >
                        <div class="form-note">Thông tin liên hệ phục vụ xác minh hoặc hỗ trợ.</div>
                    </div>

                    <div class="form-group full">
                        <label class="form-label">Địa chỉ</label>
                        <textarea
                            name="address"
                            class="form-control"
                            rows="4"
                            placeholder="Nhập địa chỉ của bạn"
                        ><?= $userAddress ?></textarea>
                        <div class="form-note">Địa chỉ cá nhân của người dùng trong hệ thống.</div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Vai trò</label>
                        <input
                            type="text"
                            class="form-control"
                            value="<?= $userRole ?>"
                            disabled
                        >
                        <div class="form-note">Vai trò được phân quyền trong hệ thống và không chỉnh sửa tại đây.</div>
                    </div>
                </div>

                <div class="btn-row">
                    <button type="submit" class="btn-main">💾 Lưu thay đổi</button>
                    <a href="/pharmacy/public/user/profile" class="btn-soft">👤 Xem hồ sơ</a>
                    <a href="/pharmacy/public/user/index" class="btn-soft">← Quay lại trang user</a>
                </div>
            </form>
        </div>
    </div>

    <div class="bottom-card">
        <h3 class="bottom-title">Lưu ý khi cập nhật thông tin</h3>
        <p class="bottom-desc">
            Hãy đảm bảo các dữ liệu bạn nhập là chính xác để việc đăng nhập, liên hệ
            và quản lý tài khoản được thuận tiện hơn.
        </p>

        <div class="tips-grid">
            <div class="tip-item">
                <strong>Email chính xác</strong>
                <span>Sử dụng email hợp lệ để dễ dàng nhận thông báo hoặc khôi phục tài khoản khi cần.</span>
            </div>

            <div class="tip-item">
                <strong>Số điện thoại đầy đủ</strong>
                <span>Cập nhật số điện thoại đang sử dụng để hỗ trợ liên hệ nhanh hơn.</span>
            </div>

            <div class="tip-item">
                <strong>Địa chỉ rõ ràng</strong>
                <span>Giữ địa chỉ luôn mới nhất để thuận tiện cho quản lý thông tin cá nhân.</span>
            </div>
        </div>
    </div>
</div>