<?php
$sale = $sale ?? [];
$invoiceItems = $invoiceItems ?? [];

$customerName = $sale['customer_name'] ?: ($sale['customer_user_name'] ?? '---');
$sellerName = $sale['seller_name'] ?? '---';
?>

<style>
    .invoice-page {
        padding: 10px 8px 30px;
    }

    .invoice-card {
        background: #fff;
        border-radius: 22px;
        box-shadow: 0 10px 24px rgba(15, 23, 42, 0.08);
        padding: 28px;
    }

    .invoice-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 20px;
        flex-wrap: wrap;
        margin-bottom: 26px;
        padding-bottom: 18px;
        border-bottom: 1px solid #e5e7eb;
    }

    .invoice-title {
        margin: 0 0 8px;
        font-size: 34px;
        font-weight: 800;
        color: #0f172a;
    }

    .invoice-sub {
        margin: 0;
        color: #64748b;
        font-size: 15px;
    }

    .invoice-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: #dcfce7;
        color: #166534;
        padding: 10px 16px;
        border-radius: 999px;
        font-weight: 800;
    }

    .invoice-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(240px, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }

    .info-box {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 16px;
    }

    .info-label {
        font-size: 13px;
        color: #64748b;
        margin-bottom: 6px;
        font-weight: 700;
        text-transform: uppercase;
    }

    .info-value {
        font-size: 18px;
        color: #0f172a;
        font-weight: 700;
    }

    .invoice-table-wrap {
        overflow-x: auto;
    }

    .invoice-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 10px;
    }

    .invoice-table thead {
        background: linear-gradient(135deg, #22c55e, #16a34a);
        color: #fff;
    }

    .invoice-table th,
    .invoice-table td {
        padding: 14px 16px;
        text-align: left;
        border-bottom: 1px solid #eef2f7;
    }

    .invoice-table tbody tr:hover {
        background: #f9fefb;
    }

    .money {
        font-weight: 800;
        color: #dc2626;
        white-space: nowrap;
    }

    .invoice-total {
        margin-top: 22px;
        display: flex;
        justify-content: flex-end;
    }

    .total-box {
        min-width: 320px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 18px;
        padding: 18px 20px;
    }

    .total-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 18px;
        font-weight: 700;
    }

    .total-row strong {
        color: #dc2626;
        font-size: 24px;
    }

    .invoice-actions {
        margin-top: 24px;
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
    }

    .btn-action {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        padding: 12px 18px;
        border-radius: 12px;
        font-weight: 700;
    }

    .btn-back {
        background: #eef2ff;
        color: #1d4ed8;
    }

    .btn-print {
        background: linear-gradient(135deg, #2563eb, #1d4ed8);
        color: #fff;
        border: none;
        cursor: pointer;
    }

    @media print {
        .invoice-actions {
            display: none;
        }

        body {
            background: #fff !important;
        }

        .invoice-card {
            box-shadow: none;
            border: none;
        }
    }

    @media (max-width: 768px) {
        .invoice-grid {
            grid-template-columns: 1fr;
        }

        .invoice-title {
            font-size: 28px;
        }

        .total-box {
            min-width: 100%;
        }
    }
</style>

<div class="invoice-page">
    <div class="invoice-card">
        <div class="invoice-header">
            <div>
                <h1 class="invoice-title">Hóa đơn bán thuốc</h1>
                <p class="invoice-sub">Chi tiết hóa đơn cho đơn hàng đã được duyệt.</p>
            </div>

            <div class="invoice-badge">
                Mã hóa đơn #<?= (int)$sale['id'] ?>
            </div>
        </div>

        <div class="invoice-grid">
            <div class="info-box">
                <div class="info-label">Khách hàng</div>
                <div class="info-value"><?= htmlspecialchars($customerName) ?></div>
            </div>

            <div class="info-box">
                <div class="info-label">Người duyệt / người bán</div>
                <div class="info-value"><?= htmlspecialchars($sellerName) ?></div>
            </div>

            <div class="info-box">
                <div class="info-label">Ngày tạo đơn</div>
                <div class="info-value"><?= htmlspecialchars($sale['created_at'] ?? '---') ?></div>
            </div>

            <div class="info-box">
                <div class="info-label">Ngày duyệt</div>
                <div class="info-value"><?= htmlspecialchars($sale['approved_at'] ?? '---') ?></div>
            </div>

            <div class="info-box" style="grid-column: 1 / -1;">
                <div class="info-label">Ghi chú</div>
                <div class="info-value"><?= htmlspecialchars($sale['note'] ?: 'Không có ghi chú') ?></div>
            </div>
        </div>

        <div class="invoice-table-wrap">
            <table class="invoice-table">
                <thead>
                    <tr>
                        <th>STT</th>
                        <th>Tên thuốc</th>
                        <th>Đơn vị</th>
                        <th>Số lượng</th>
                        <th>Đơn giá</th>
                        <th>Thành tiền</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($invoiceItems)): ?>
                        <?php foreach ($invoiceItems as $index => $item): ?>
                            <?php
                                $qty = (int)($item['quantity'] ?? 0);
                                $price = (float)($item['unit_price'] ?? 0);
                                $subtotal = (float)($item['subtotal'] ?? ($qty * $price));
                            ?>
                            <tr>
                                <td><?= $index + 1 ?></td>
                                <td><?= htmlspecialchars($item['medicine_name'] ?? '---') ?></td>
                                <td><?= htmlspecialchars($item['medicine_unit'] ?? '---') ?></td>
                                <td><?= $qty ?></td>
                                <td class="money"><?= number_format($price, 0, ',', '.') ?> đ</td>
                                <td class="money"><?= number_format($subtotal, 0, ',', '.') ?> đ</td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6">Không có dữ liệu chi tiết hóa đơn.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="invoice-total">
            <div class="total-box">
                <div class="total-row">
                    <span>Tổng cộng</span>
                    <strong><?= number_format((float)($sale['total_amount'] ?? 0), 0, ',', '.') ?> đ</strong>
                </div>
            </div>
        </div>

        <div class="invoice-actions">
            <a href="/pharmacy/public/sale/index" class="btn-action btn-back">Quay lại danh sách đơn</a>
            <button type="button" class="btn-action btn-print" onclick="window.print()">In hóa đơn</button>
        </div>
    </div>
</div>