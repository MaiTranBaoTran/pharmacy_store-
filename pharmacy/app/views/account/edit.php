<h2>Sửa tài khoản</h2>

<?php if (!empty($error)): ?>
    <div style="padding:10px 12px; margin-bottom:12px; background:#fee2e2; color:#991b1b; border-radius:8px;">
        <?= htmlspecialchars($error) ?>
    </div>
<?php endif; ?>

<form method="post" style="max-width:700px; background:#fff; padding:20px; border-radius:10px;">
    <p>
        <label>Họ tên</label><br>
        <input type="text" name="name"
               value="<?= htmlspecialchars($userEdit['name'] ?? '') ?>"
               required style="width:100%; padding:10px;">
    </p>

    <p>
        <label>Email</label><br>
        <input type="email" name="email"
               value="<?= htmlspecialchars($userEdit['email'] ?? '') ?>"
               required style="width:100%; padding:10px;">
    </p>

    <p>
        <label>Số điện thoại</label><br>
        <input type="text" name="phone"
               value="<?= htmlspecialchars($userEdit['phone'] ?? '') ?>"
               style="width:100%; padding:10px;">
    </p>

    <p>
        <label>Địa chỉ</label><br>
        <input type="text" name="address"
               value="<?= htmlspecialchars($userEdit['address'] ?? '') ?>"
               style="width:100%; padding:10px;">
    </p>

    <p>
        <label>Mật khẩu mới (để trống nếu không đổi)</label><br>
        <input type="password" name="password" style="width:100%; padding:10px;">
    </p>

    <p>
        <label>Vai trò</label><br>
        <select name="role_id" style="width:100%; padding:10px;">
            <?php foreach ($roles as $role): ?>
                <option value="<?= (int)$role['id'] ?>"
                    <?= ((int)$role['id'] === (int)($userEdit['role_id'] ?? 0)) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($role['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </p>

    <p>
        <label>
            <input type="checkbox" name="is_active"
                <?= ((int)($userEdit['is_active'] ?? 0) === 1) ? 'checked' : '' ?>>
            Hoạt động
        </label>
    </p>

    <p style="margin-top:16px;">
        <button type="submit"
                style="padding:10px 16px; background:#16a34a; color:#fff; border:none; border-radius:8px;">
            Cập nhật
        </button>

        <a href="/pharmacy/public/account/index"
           style="display:inline-block; margin-left:10px; text-decoration:none;">
            Quay lại
        </a>
    </p>
</form>