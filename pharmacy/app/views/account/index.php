<h2>Quản lý tài khoản</h2>

<?php if (!empty($success)): ?>
    <div style="padding:10px 12px; margin-bottom:12px; background:#dcfce7; color:#166534; border-radius:8px;">
        <?= htmlspecialchars($success) ?>
    </div>
<?php endif; ?>

<?php if (!empty($error)): ?>
    <div style="padding:10px 12px; margin-bottom:12px; background:#fee2e2; color:#991b1b; border-radius:8px;">
        <?= htmlspecialchars($error) ?>
    </div>
<?php endif; ?>

<div style="margin-bottom:16px;">
    <a href="/pharmacy/public/account/create"
       style="display:inline-block; padding:10px 16px; background:#16a34a; color:#fff; text-decoration:none; border-radius:8px;">
        + Thêm tài khoản
    </a>
</div>

<table border="1" cellpadding="10" cellspacing="0" width="100%" style="border-collapse:collapse; background:#fff;">
    <thead style="background:#f1f5f9;">
        <tr>
            <th>ID</th>
            <th>Họ tên</th>
            <th>Email</th>
            <th>SĐT</th>
            <th>Địa chỉ</th>
            <th>Vai trò</th>
            <th>Trạng thái</th>
            <th>Thao tác</th>
        </tr>
    </thead>
    <tbody>
        <?php if (!empty($users)): ?>
            <?php foreach ($users as $u): ?>
                <tr>
                    <td><?= (int)$u['id'] ?></td>
                    <td><?= htmlspecialchars($u['name'] ?? '') ?></td>
                    <td><?= htmlspecialchars($u['email'] ?? '') ?></td>
                    <td><?= htmlspecialchars($u['phone'] ?? '') ?></td>
                    <td><?= htmlspecialchars($u['address'] ?? '') ?></td>
                    <td><?= htmlspecialchars($u['role'] ?? '') ?></td>
                    <td><?= ((int)($u['is_active'] ?? 0) === 1) ? 'Hoạt động' : 'Khóa' ?></td>
                    <td>
                        <a href="/pharmacy/public/account/edit?id=<?= (int)$u['id'] ?>">Sửa</a> |
                        <a href="/pharmacy/public/account/delete?id=<?= (int)$u['id'] ?>"
                           onclick="return confirm('Bạn có chắc muốn xóa tài khoản này không?')">
                            Xóa
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="8" style="text-align:center;">Chưa có tài khoản nào.</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>
