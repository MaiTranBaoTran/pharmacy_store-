<?php
$items = $items ?? [];
$totalAmount = $totalAmount ?? 0;
$error = $error ?? null;
$success = $success ?? null;
?>

<div class="cart-page">
    <div class="page-header">
        <div>
            <h2>🛒 Giỏ hàng</h2>
            <p>Kiểm tra thuốc đã chọn, cập nhật số lượng và gửi đơn hàng để quản trị duyệt.</p>
        </div>
    </div>

    <?php if (!empty($error)): ?>
        <div class="alert-box error-box"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <?php if (!empty($success)): ?>
        <div class="alert-box success-box"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <?php if (empty($items)): ?>
        <div class="empty-cart-card">
            <div class="empty-icon">🛍️</div>
            <h3>Giỏ hàng đang trống</h3>
            <p>Bạn chưa thêm thuốc nào vào giỏ hàng.</p>
            <a href="/pharmacy/public/sale/create" class="btn-shop">Tiếp tục chọn thuốc</a>
        </div>
    <?php else: ?>
        <div class="cart-layout">
            <div class="cart-table-card">
                <div class="table-responsive">
                    <table class="cart-table">
                        <thead>
                            <tr>
                                <th>Thuốc</th>
                                <th>Đơn giá</th>
                                <th>Số lượng</th>
                                <th>Thành tiền</th>
                                <th>Xóa</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($items as $item): ?>
                                <?php
                                    $medicineId = (int)($item['id'] ?? $item['medicine_id'] ?? 0);
                                    $name = $item['name'] ?? 'Không rõ';
                                    $unitPrice = (float)($item['unit_price'] ?? $item['price'] ?? 0);
                                    $quantity = (int)($item['quantity'] ?? 0);
                                    $lineTotal = $unitPrice * $quantity;
                                ?>
                                <tr>
                                    <td>
                                        <div class="medicine-cell">
                                            <div class="medicine-avatar">💊</div>
                                            <div>
                                                <div class="medicine-name"><?= htmlspecialchars($name) ?></div>
                                                <div class="medicine-sub">Mã thuốc: <?= $medicineId ?></div>
                                            </div>
                                        </div>
                                    </td>

                                    <td class="price-cell">
                                        <?= number_format($unitPrice, 0, ',', '.') ?> đ
                                    </td>

                                    <td>
                                        <form method="POST" action="/pharmacy/public/cart/update" class="qty-form">
                                            <input type="hidden" name="medicine_id" value="<?= $medicineId ?>">
                                            <input
                                                type="number"
                                                name="quantity"
                                                min="1"
                                                value="<?= $quantity ?>"
                                                class="qty-input"
                                                required
                                            >
                                            <button type="submit" class="btn-update">Cập nhật</button>
                                        </form>
                                    </td>

                                    <td class="total-cell">
                                        <?= number_format($lineTotal, 0, ',', '.') ?> đ
                                    </td>

                                    <td>
                                        <a
                                            href="/pharmacy/public/cart/remove?id=<?= $medicineId ?>"
                                            class="btn-remove"
                                            onclick="return confirm('Bạn có chắc muốn xóa thuốc này khỏi giỏ hàng?')"
                                        >
                                            Xóa
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="summary-card">
                <h3>Tóm tắt đơn hàng</h3>

                <div class="summary-row">
                    <span>Số mặt hàng</span>
                    <strong><?= count($items) ?></strong>
                </div>

                <div class="summary-row total">
                    <span>Tổng đơn hàng</span>
                    <strong><?= number_format((float)$totalAmount, 0, ',', '.') ?> đ</strong>
                </div>

                <div class="order-note-box">
                    <strong>Lưu ý:</strong>
                    Sau khi gửi đơn, đơn hàng sẽ ở trạng thái <span>chờ quản trị duyệt</span>. 
                    Quản trị viên duyệt xong thì đơn mới được xác nhận.
                </div>

                <form method="POST" action="/pharmacy/public/cart/checkout" class="checkout-form">
                    <div class="form-group">
                        <label for="customer_name">Tên khách hàng</label>
                        <input
                            type="text"
                            name="customer_name"
                            id="customer_name"
                            placeholder="Nhập tên khách hàng"
                        >
                    </div>

                    <div class="form-group">
                        <label for="note">Ghi chú</label>
                        <textarea
                            name="note"
                            id="note"
                            rows="4"
                            placeholder="Nhập ghi chú nếu có"
                        ></textarea>
                    </div>

                    <button type="submit" class="btn-checkout">Gửi đơn chờ duyệt</button>
                    <a href="/pharmacy/public/sale/create" class="btn-continue">Tiếp tục chọn thuốc</a>
                </form>
            </div>
        </div>
    <?php endif; ?>
</div>

<style>
.cart-page {
    padding: 10px 8px 30px;
}

.page-header {
    margin-bottom: 22px;
}

.page-header h2 {
    margin: 0 0 8px;
    font-size: 42px;
    font-weight: 800;
    color: #1f2937;
}

.page-header p {
    margin: 0;
    color: #6b7280;
    font-size: 16px;
}

.alert-box {
    padding: 14px 16px;
    border-radius: 12px;
    margin-bottom: 18px;
    font-weight: 700;
    box-shadow: 0 8px 18px rgba(15, 23, 42, 0.05);
}

.error-box {
    background: linear-gradient(135deg, #fee2e2, #fecaca);
    color: #b91c1c;
    border: 1px solid #fca5a5;
}

.success-box {
    background: linear-gradient(135deg, #dcfce7, #bbf7d0);
    color: #166534;
    border: 1px solid #86efac;
}

.empty-cart-card {
    background: #fff;
    border-radius: 20px;
    padding: 40px 24px;
    text-align: center;
    box-shadow: 0 10px 24px rgba(15, 23, 42, 0.08);
}

.empty-icon {
    font-size: 56px;
    margin-bottom: 10px;
}

.empty-cart-card h3 {
    margin: 0 0 10px;
    font-size: 28px;
    color: #1f2937;
}

.empty-cart-card p {
    margin: 0 0 20px;
    color: #6b7280;
    font-size: 16px;
}

.btn-shop {
    display: inline-block;
    background: linear-gradient(135deg, #22c55e, #16a34a);
    color: #fff;
    text-decoration: none;
    padding: 13px 20px;
    border-radius: 12px;
    font-weight: 700;
    box-shadow: 0 8px 18px rgba(34, 197, 94, 0.18);
}

.cart-layout {
    display: grid;
    grid-template-columns: 1.6fr 0.9fr;
    gap: 22px;
}

.cart-table-card,
.summary-card {
    background: #fff;
    border-radius: 20px;
    box-shadow: 0 10px 24px rgba(15, 23, 42, 0.08);
    overflow: hidden;
}

.table-responsive {
    overflow-x: auto;
}

.cart-table {
    width: 100%;
    border-collapse: collapse;
}

.cart-table thead {
    background: linear-gradient(135deg, #22c55e, #16a34a);
    color: #fff;
}

.cart-table th {
    text-align: left;
    padding: 16px 18px;
    font-size: 15px;
    font-weight: 700;
    white-space: nowrap;
}

.cart-table td {
    padding: 16px 18px;
    border-bottom: 1px solid #eef2f7;
    vertical-align: middle;
}

.cart-table tbody tr:hover {
    background: #f9fefb;
}

.medicine-cell {
    display: flex;
    align-items: center;
    gap: 12px;
}

.medicine-avatar {
    width: 48px;
    height: 48px;
    border-radius: 14px;
    background: #dcfce7;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
}

.medicine-name {
    font-weight: 700;
    color: #111827;
    margin-bottom: 4px;
}

.medicine-sub {
    color: #6b7280;
    font-size: 13px;
}

.price-cell,
.total-cell {
    font-weight: 800;
    color: #dc2626;
    white-space: nowrap;
}

.qty-form {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
}

.qty-input {
    width: 90px;
    height: 42px;
    border: 1px solid #d1d5db;
    border-radius: 10px;
    padding: 0 10px;
    font-size: 15px;
    outline: none;
}

.qty-input:focus {
    border-color: #22c55e;
    box-shadow: 0 0 0 4px rgba(34, 197, 94, 0.12);
}

.btn-update {
    border: none;
    background: #2563eb;
    color: #fff;
    height: 42px;
    padding: 0 14px;
    border-radius: 10px;
    font-weight: 700;
    cursor: pointer;
}

.btn-remove {
    display: inline-block;
    background: #fee2e2;
    color: #b91c1c;
    text-decoration: none;
    padding: 10px 14px;
    border-radius: 10px;
    font-weight: 700;
}

.summary-card {
    padding: 24px;
    height: fit-content;
}

.summary-card h3 {
    margin: 0 0 18px;
    font-size: 26px;
    color: #1f2937;
}

.summary-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 14px 0;
    border-bottom: 1px solid #eef2f7;
    color: #374151;
}

.summary-row.total {
    font-size: 18px;
}

.summary-row.total strong {
    color: #dc2626;
    font-size: 22px;
}

.order-note-box {
    margin-top: 18px;
    padding: 14px 16px;
    border-radius: 14px;
    background: #eff6ff;
    color: #1e3a8a;
    font-size: 14px;
    line-height: 1.6;
}

.order-note-box span {
    font-weight: 800;
    color: #1d4ed8;
}

.checkout-form {
    margin-top: 20px;
}

.form-group {
    margin-bottom: 16px;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    font-size: 15px;
    font-weight: 700;
    color: #1f2937;
}

.form-group input,
.form-group textarea {
    width: 100%;
    border: 1px solid #d1d5db;
    border-radius: 12px;
    padding: 12px 14px;
    font-size: 15px;
    background: #f9fafb;
    outline: none;
}

.form-group input:focus,
.form-group textarea:focus {
    border-color: #22c55e;
    background: #fff;
    box-shadow: 0 0 0 4px rgba(34, 197, 94, 0.12);
}

.btn-checkout,
.btn-continue {
    width: 100%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    height: 48px;
    border-radius: 12px;
    font-size: 16px;
    font-weight: 700;
    text-decoration: none;
}

.btn-checkout {
    border: none;
    background: linear-gradient(135deg, #22c55e, #16a34a);
    color: #fff;
    cursor: pointer;
    margin-bottom: 12px;
    box-shadow: 0 10px 20px rgba(34, 197, 94, 0.18);
}

.btn-continue {
    background: #eef2ff;
    color: #1d4ed8;
}

@media (max-width: 992px) {
    .cart-layout {
        grid-template-columns: 1fr;
    }

    .page-header h2 {
        font-size: 32px;
    }
}
</style>