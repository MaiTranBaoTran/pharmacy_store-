<style>
    :root{
        --primary:#22c55e;
        --primary-dark:#16a34a;
        --primary-soft:#86efac;
        --accent:#6ee7b7;
        --bg1:#f0fdf4;
        --bg2:#ecfeff;
        --text:#0f172a;
        --muted:#64748b;
        --white:rgba(255,255,255,0.72);
        --border:rgba(255,255,255,0.45);
        --shadow:0 20px 50px rgba(15, 23, 42, 0.12);
        --glow:0 0 30px rgba(34, 197, 94, 0.22);
        --radius:24px;
    }

    *{
        box-sizing:border-box;
    }

    html,
    body,
    input,
    button,
    textarea,
    select,
    a,
    div,
    span,
    p,
    h1,
    h2,
    h3,
    h4,
    h5,
    h6,
    strong,
    label,
    small{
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
        overflow-x:hidden;
    }

    .user-page{
        position:relative;
        max-width:1250px;
        margin:40px auto 70px;
        padding:0 20px;
    }

    .sparkles{
        position:absolute;
        inset:0;
        pointer-events:none;
        overflow:hidden;
    }

    .sparkles span{
        position:absolute;
        width:10px;
        height:10px;
        background:rgba(255,255,255,0.9);
        border-radius:50%;
        box-shadow:0 0 18px rgba(255,255,255,0.95);
        animation:twinkle 4s infinite ease-in-out;
    }

    .sparkles span:nth-child(1){ top:8%; left:8%; animation-delay:0s; }
    .sparkles span:nth-child(2){ top:12%; right:15%; animation-delay:1s; }
    .sparkles span:nth-child(3){ top:40%; left:4%; animation-delay:2s; }
    .sparkles span:nth-child(4){ top:58%; right:6%; animation-delay:1.5s; }
    .sparkles span:nth-child(5){ bottom:18%; left:18%; animation-delay:2.5s; }
    .sparkles span:nth-child(6){ bottom:10%; right:20%; animation-delay:0.8s; }

    @keyframes twinkle{
        0%, 100%{
            transform:scale(0.8);
            opacity:0.3;
        }
        50%{
            transform:scale(1.5);
            opacity:1;
        }
    }

    .hero-card{
        position:relative;
        display:grid;
        grid-template-columns:1.3fr 0.9fr;
        gap:24px;
        background:linear-gradient(135deg, rgba(255,255,255,0.78), rgba(255,255,255,0.54));
        border:1px solid var(--border);
        backdrop-filter:blur(18px);
        -webkit-backdrop-filter:blur(18px);
        border-radius:32px;
        box-shadow:var(--shadow);
        padding:34px;
        overflow:hidden;
    }

    .hero-card::before{
        content:"";
        position:absolute;
        width:260px;
        height:260px;
        border-radius:50%;
        background:radial-gradient(circle, rgba(34,197,94,0.18), transparent 70%);
        top:-80px;
        right:-60px;
    }

    .hero-card::after{
        content:"";
        position:absolute;
        width:200px;
        height:200px;
        border-radius:50%;
        background:radial-gradient(circle, rgba(110,231,183,0.18), transparent 70%);
        bottom:-70px;
        left:-60px;
    }

    .hero-left,
    .hero-right{
        position:relative;
        z-index:1;
    }

    .mini-badge{
        display:inline-flex;
        align-items:center;
        gap:8px;
        padding:9px 14px;
        border-radius:999px;
        background:rgba(34,197,94,0.12);
        color:#166534;
        font-size:13px;
        font-weight:700;
        margin-bottom:16px;
        box-shadow:var(--glow);
    }

    .hero-title{
        margin:0;
        font-size:52px;
        line-height:1.08;
        font-weight:800;
        letter-spacing:-1px;
        font-family:"Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
    }

    .hero-title .shine{
        background:linear-gradient(90deg, #166534, #22c55e, #6ee7b7, #16a34a);
        background-size:250% auto;
        color:transparent;
        -webkit-background-clip:text;
        background-clip:text;
        animation:shineText 5s linear infinite;
    }

    @keyframes shineText{
        to{
            background-position:250% center;
        }
    }

    .hero-desc{
        margin:16px 0 0;
        color:var(--muted);
        font-size:17px;
        line-height:1.75;
        max-width:700px;
    }

    .quick-actions{
        display:flex;
        flex-wrap:wrap;
        gap:14px;
        margin-top:24px;
    }

    .btn-main,
    .btn-soft{
        text-decoration:none;
        display:inline-flex;
        align-items:center;
        justify-content:center;
        gap:10px;
        padding:14px 20px;
        border-radius:16px;
        font-weight:700;
        transition:all 0.25s ease;
    }

    .btn-main{
        color:#fff;
        background:linear-gradient(135deg, var(--primary), var(--primary-dark));
        box-shadow:0 14px 28px rgba(34,197,94,0.28);
    }

    .btn-main:hover{
        transform:translateY(-3px) scale(1.01);
    }

    .btn-soft{
        color:#166534;
        background:rgba(255,255,255,0.68);
        border:1px solid rgba(34,197,94,0.16);
    }

    .btn-soft:hover{
        transform:translateY(-2px);
        background:#fff;
    }

    .profile-card{
        position:relative;
        background:linear-gradient(180deg, rgba(255,255,255,0.86), rgba(255,255,255,0.66));
        border:1px solid rgba(255,255,255,0.55);
        border-radius:28px;
        padding:26px 24px;
        box-shadow:var(--shadow);
        overflow:hidden;
    }

    .profile-card::before{
        content:"";
        position:absolute;
        inset:auto -40px -60px auto;
        width:160px;
        height:160px;
        border-radius:50%;
        background:radial-gradient(circle, rgba(34,197,94,0.18), transparent 70%);
    }

    .avatar{
        width:88px;
        height:88px;
        border-radius:50%;
        display:flex;
        align-items:center;
        justify-content:center;
        background:linear-gradient(135deg, #22c55e, #86efac);
        color:#fff;
        font-size:34px;
        font-weight:800;
        box-shadow:0 14px 28px rgba(34,197,94,0.24);
        margin-bottom:16px;
        font-family:"Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
    }

    .profile-name{
        margin:0;
        font-size:28px;
        font-weight:800;
        font-family:"Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
    }

    .profile-role{
        display:inline-flex;
        margin-top:10px;
        padding:8px 12px;
        border-radius:999px;
        font-size:13px;
        font-weight:700;
        background:rgba(34,197,94,0.12);
        color:#166534;
    }

    .profile-note{
        margin-top:14px;
        color:var(--muted);
        line-height:1.7;
        font-size:14px;
    }

    .info-grid{
        margin-top:24px;
        display:grid;
        grid-template-columns:repeat(2, 1fr);
        gap:20px;
    }

    .info-card{
        position:relative;
        background:linear-gradient(180deg, rgba(255,255,255,0.78), rgba(255,255,255,0.58));
        border:1px solid rgba(255,255,255,0.5);
        backdrop-filter:blur(14px);
        -webkit-backdrop-filter:blur(14px);
        border-radius:24px;
        padding:24px;
        box-shadow:var(--shadow);
        overflow:hidden;
        transition:transform 0.25s ease, box-shadow 0.25s ease;
    }

    .info-card:hover{
        transform:translateY(-6px);
        box-shadow:0 24px 50px rgba(15,23,42,0.14);
    }

    .info-icon{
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

    .info-label{
        font-size:13px;
        color:var(--muted);
        font-weight:700;
        text-transform:uppercase;
        letter-spacing:0.08em;
        margin-bottom:8px;
    }

    .info-value{
        font-size:28px;
        font-weight:800;
        line-height:1.25;
        word-break:break-word;
        font-family:"Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
    }

    .info-sub{
        margin-top:8px;
        color:var(--muted);
        line-height:1.6;
        font-size:14px;
    }

    .account-manage-section{
        margin-top:24px;
        background:linear-gradient(180deg, rgba(255,255,255,0.82), rgba(255,255,255,0.62));
        border:1px solid rgba(255,255,255,0.5);
        border-radius:26px;
        box-shadow:var(--shadow);
        padding:28px;
    }

    .account-manage-header{
        margin-bottom:22px;
    }

    .account-manage-badge{
        display:inline-flex;
        align-items:center;
        gap:8px;
        padding:9px 14px;
        border-radius:999px;
        background:rgba(34,197,94,0.12);
        color:#166534;
        font-size:13px;
        font-weight:700;
        margin-bottom:12px;
        box-shadow:var(--glow);
    }

    .account-manage-title{
        margin:0 0 10px;
        font-size:28px;
        font-weight:800;
        font-family:"Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
    }

    .account-manage-desc{
        margin:0;
        color:var(--muted);
        line-height:1.7;
        max-width:760px;
    }

    .account-manage-grid{
        margin-top:22px;
        display:grid;
        grid-template-columns:repeat(3, 1fr);
        gap:18px;
    }

    .account-manage-card{
        background:rgba(255,255,255,0.72);
        border:1px solid rgba(255,255,255,0.58);
        border-radius:22px;
        padding:22px;
        transition:all 0.25s ease;
        box-shadow:0 16px 34px rgba(15,23,42,0.06);
    }

    .account-manage-card:hover{
        transform:translateY(-5px);
        box-shadow:0 20px 40px rgba(15,23,42,0.10);
    }

    .account-manage-icon{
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

    .account-manage-card h4{
        margin:0 0 8px;
        font-size:20px;
        font-weight:800;
        font-family:"Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
    }

    .account-manage-card p{
        margin:0 0 16px;
        color:var(--muted);
        line-height:1.65;
        font-size:14px;
    }

    .account-manage-link{
        text-decoration:none;
        display:inline-flex;
        align-items:center;
        justify-content:center;
        gap:8px;
        padding:12px 16px;
        border-radius:14px;
        font-weight:700;
        color:#fff;
        background:linear-gradient(135deg, var(--primary), var(--primary-dark));
        box-shadow:0 12px 24px rgba(34,197,94,0.22);
        transition:all 0.25s ease;
    }

    .account-manage-link:hover{
        transform:translateY(-2px);
    }

    .glass-panel{
        margin-top:24px;
        background:linear-gradient(180deg, rgba(255,255,255,0.8), rgba(255,255,255,0.62));
        border:1px solid rgba(255,255,255,0.48);
        border-radius:26px;
        box-shadow:var(--shadow);
        padding:28px;
    }

    .panel-title{
        margin:0 0 10px;
        font-size:28px;
        font-weight:800;
        font-family:"Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
    }

    .panel-desc{
        margin:0 0 24px;
        color:var(--muted);
        line-height:1.7;
    }

    .feature-list{
        display:grid;
        grid-template-columns:repeat(2, 1fr);
        gap:16px;
    }

    .feature-item{
        background:rgba(255,255,255,0.7);
        border:1px solid rgba(255,255,255,0.58);
        border-radius:20px;
        padding:18px;
        display:flex;
        gap:14px;
        align-items:flex-start;
        transition:all 0.25s ease;
    }

    .feature-item:hover{
        transform:translateY(-4px);
        box-shadow:0 16px 34px rgba(15,23,42,0.08);
    }

    .feature-emoji{
        width:42px;
        height:42px;
        border-radius:14px;
        flex-shrink:0;
        display:flex;
        align-items:center;
        justify-content:center;
        background:rgba(34,197,94,0.12);
        font-size:20px;
    }

    .feature-item strong{
        display:block;
        margin-bottom:6px;
        font-size:16px;
        font-family:"Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
    }

    .feature-item span{
        color:var(--muted);
        line-height:1.6;
        font-size:14px;
    }

    @media (max-width: 992px){
        .hero-card{
            grid-template-columns:1fr;
        }

        .info-grid{
            grid-template-columns:1fr;
        }

        .account-manage-grid{
            grid-template-columns:1fr;
        }

        .feature-list{
            grid-template-columns:1fr;
        }

        .hero-title{
            font-size:40px;
        }
    }

    @media (max-width: 768px){
        .user-page{
            margin:24px auto 50px;
            padding:0 14px;
        }

        .hero-card,
        .glass-panel,
        .account-manage-section{
            padding:20px;
            border-radius:22px;
        }

        .profile-card{
            padding:20px;
            border-radius:22px;
        }

        .hero-title{
            font-size:32px;
        }

        .hero-desc{
            font-size:15px;
        }

        .info-value{
            font-size:22px;
        }

        .quick-actions{
            flex-direction:column;
        }

        .btn-main,
        .btn-soft{
            width:100%;
        }
    }
</style>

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

    $rawUserPhone = trim($user['phone'] ?? '');
    if ($rawUserPhone === '') {
        $rawUserPhone = 'Chưa cập nhật';
    }

    $rawUserAddress = trim($user['address'] ?? '');
    if ($rawUserAddress === '') {
        $rawUserAddress = 'Chưa cập nhật';
    }

    $userName = htmlspecialchars($rawUserName);
    $userEmail = htmlspecialchars($rawUserEmail);
    $userRole = htmlspecialchars($rawUserRole);
    $userPhone = htmlspecialchars($rawUserPhone);
    $userAddress = htmlspecialchars($rawUserAddress);

    $firstChar = mb_substr($rawUserName, 0, 1, 'UTF-8');
    $avatarLetter = htmlspecialchars(mb_strtoupper($firstChar, 'UTF-8'));
?>

<div class="user-page">
    <div class="sparkles">
        <span></span>
        <span></span>
        <span></span>
        <span></span>
        <span></span>
        <span></span>
    </div>

    <div class="hero-card">
        <div class="hero-left">
            <div class="mini-badge">✨ Khu vực người dùng</div>
            <h1 class="hero-title">
                Chào mừng trở lại, <span class="shine"><?= $userName ?></span>
            </h1>
            <p class="hero-desc">
                Bạn đã đăng nhập thành công vào hệ thống quản lý nhà thuốc. Tại đây bạn có thể theo dõi thông tin cá nhân, thao tác bán thuốc, xem đơn hàng và quản lý giỏ hàng một cách nhanh chóng, trực quan và hiện đại hơn.
            </p>

            <div class="quick-actions">
                <a href="/pharmacy/public/sale/create" class="btn-main">💊 Mua thuốc ngay</a>
                <a href="/pharmacy/public/cart/index" class="btn-soft">🛒 Xem giỏ hàng</a>
            </div>
        </div>

        <div class="hero-right">
            <div class="profile-card">
                <div class="avatar"><?= $avatarLetter ?></div>
                <h2 class="profile-name"><?= $userName ?></h2>
                <div class="profile-role">🌿 Vai trò: <?= $userRole ?></div>
                <div class="profile-note">
                    Hồ sơ của bạn đang sẵn sàng để thao tác trong hệ thống. Giao diện này được tối ưu để làm việc nhanh, dễ nhìn và nổi bật hơn.
                </div>
            </div>
        </div>
    </div>

    <div class="info-grid">
        <div class="info-card">
            <div class="info-icon">👤</div>
            <div class="info-label">Họ tên</div>
            <div class="info-value"><?= $userName ?></div>
            <div class="info-sub">Thông tin định danh hiển thị cho tài khoản của bạn.</div>
        </div>

        <div class="info-card">
            <div class="info-icon">📧</div>
            <div class="info-label">Email</div>
            <div class="info-value"><?= $userEmail ?></div>
            <div class="info-sub">Địa chỉ email dùng để đăng nhập hoặc liên hệ trong hệ thống.</div>
        </div>

        <div class="info-card">
            <div class="info-icon">🛡️</div>
            <div class="info-label">Vai trò</div>
            <div class="info-value"><?= $userRole ?></div>
            <div class="info-sub">Quyền truy cập hiện tại của bạn trong hệ thống quản lý nhà thuốc.</div>
        </div>

        <div class="info-card">
            <div class="info-icon">📱</div>
            <div class="info-label">Số điện thoại</div>
            <div class="info-value"><?= $userPhone ?></div>
            <div class="info-sub">Thông tin liên hệ cá nhân phục vụ xác minh hoặc hỗ trợ.</div>
        </div>

        <div class="info-card">
            <div class="info-icon">📍</div>
            <div class="info-label">Địa chỉ</div>
            <div class="info-value"><?= $userAddress ?></div>
            <div class="info-sub">Địa chỉ hiện tại của bạn trong hệ thống.</div>
        </div>
    </div>

    <div class="account-manage-section">
        <div class="account-manage-header">
            <div class="account-manage-badge">⚙️ Quản lý tài khoản</div>
            <h3 class="account-manage-title">Thiết lập cá nhân & bảo mật</h3>
            <p class="account-manage-desc">
                Tại đây bạn có thể xem hồ sơ, cập nhật thông tin tài khoản và đổi mật khẩu
                để quản lý tài khoản thuận tiện hơn trong hệ thống.
            </p>
        </div>

        <div class="account-manage-grid">
            <div class="account-manage-card">
                <div class="account-manage-icon">👤</div>
                <h4>Xem thông tin</h4>
                <p>Xem đầy đủ hồ sơ cá nhân, email, số điện thoại, địa chỉ và vai trò hiện tại của bạn trong hệ thống.</p>
                <a href="/pharmacy/public/user/profile" class="account-manage-link">Xem chi tiết</a>
            </div>

            <div class="account-manage-card">
                <div class="account-manage-icon">✏️</div>
                <h4>Cập nhật tài khoản</h4>
                <p>Chỉnh sửa họ tên, email, số điện thoại và địa chỉ cá nhân của bạn.</p>
                <a href="/pharmacy/public/user/edit" class="account-manage-link">Cập nhật ngay</a>
            </div>

            <div class="account-manage-card">
                <div class="account-manage-icon">🔒</div>
                <h4>Đổi mật khẩu</h4>
                <p>Thay đổi mật khẩu để tăng tính bảo mật và bảo vệ tài khoản của bạn tốt hơn.</p>
                <a href="/pharmacy/public/user/changePassword" class="account-manage-link">Đổi mật khẩu</a>
            </div>
        </div>
    </div>

    <div class="glass-panel">
        <h3 class="panel-title">Không gian làm việc lung linh hơn ✨</h3>
        <p class="panel-desc">
            Giao diện mới tập trung vào cảm giác sáng, sạch, mềm mại và hiện đại hơn. Hiệu ứng glow, glass và sparkle được dùng nhẹ để tạo cảm giác nổi bật mà vẫn giữ sự chuyên nghiệp cho hệ thống.
        </p>

        <div class="feature-list">
            <div class="feature-item">
                <div class="feature-emoji">💰</div>
                <div>
                    <strong>Bán thuốc nhanh</strong>
                    <span>Tạo giao dịch nhanh với trải nghiệm trực quan, giảm thao tác rườm rà.</span>
                </div>
            </div>

            <div class="feature-item">
                <div class="feature-emoji">🛒</div>
                <div>
                    <strong>Giỏ hàng tiện lợi</strong>
                    <span>Theo dõi thuốc đang chọn và kiểm tra đơn trước khi hoàn tất.</span>
                </div>
            </div>

            <div class="feature-item">
                <div class="feature-emoji">📋</div>
                <div>
                    <strong>Xem đơn bán</strong>
                    <span>Truy cập danh sách đơn đã tạo với bố cục rõ ràng, dễ kiểm tra.</span>
                </div>
            </div>

            <div class="feature-item">
                <div class="feature-emoji">🌟</div>
                <div>
                    <strong>Giao diện nổi bật</strong>
                    <span>Phong cách hiện đại với hiệu ứng lấp lánh nhẹ giúp tổng thể cuốn hút hơn.</span>
                </div>
            </div>
        </div>
    </div>
</div>