<h2>Thêm tài khoản</h2>

<?php if (!empty($error)): ?>
    <div style="padding:10px 12px; margin-bottom:12px; background:#fee2e2; color:#991b1b; border-radius:8px;">
        <?= htmlspecialchars($error) ?>
    </div>
<?php endif; ?>

<form method="post" style="max-width:700px; background:#fff; padding:20px; border-radius:10px;">
    <p>
        <label>Họ tên</label><br>
        <input type="text" name="name" required style="width:100%; padding:10px;">
    </p>

    <p>
        <label>Email</label><br>
        <input type="email" name="email" required style="width:100%; padding:10px;">
    </p>

    <p>
        <label>Số điện thoại</label><br>
        <input type="text" name="phone" style="width:100%; padding:10px;">
    </p>

    <p>
        <label>Địa chỉ</label><br>
        <input type="text" name="address" style="width:100%; padding:10px;">
    </p>

    <p>
        <label>Mật khẩu</label><br>
        <div style="position:relative;">
            <input 
                type="password" 
                name="password" 
                id="password" 
                required 
                style="width:100%; padding:10px 45px 10px 10px; box-sizing:border-box;"
            >

            <span 
                onclick="togglePassword()" 
                id="togglePassword"
                style="
                    position:absolute;
                    right:12px;
                    top:50%;
                    transform:translateY(-50%);
                    cursor:pointer;
                    color:#16a34a;
                    font-size:20px;
                    user-select:none;
                "
                title="Hiện/Ẩn mật khẩu"
            >
                👁
            </span>
        </div>
    </p>

    <p>
        <label>Vai trò</label><br>
        <select name="role_id" style="width:100%; padding:10px;">
            <?php foreach ($roles as $role): ?>
                <option value="<?= (int)$role['id'] ?>">
                    <?= htmlspecialchars($role['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </p>

    <p>
        <label>
            <input type="checkbox" name="is_active" checked>
            Hoạt động
        </label>
    </p>

    <p style="margin-top:16px;">
        <button type="submit"
                style="padding:10px 16px; background:#16a34a; color:#fff; border:none; border-radius:8px; cursor:pointer;">
            Lưu
        </button>

        <a href="/pharmacy/public/account/index"
           style="display:inline-block; margin-left:10px; text-decoration:none; color:#2563eb;">
            Quay lại
        </a>
    </p>
</form>

<script>
function togglePassword() {
    const passwordInput = document.getElementById('password');
    const toggleIcon = document.getElementById('togglePassword');

    if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        toggleIcon.textContent = '🙈';
    } else {
        passwordInput.type = 'password';
        toggleIcon.textContent = '👁';
    }
}
</script>