<?php
$sales = $sales ?? [];
$user = $user ?? [];
?>

<style>
    :root {
        --primary: #22c55e;
        --primary-dark: #16a34a;
        --danger: #ef4444;
        --danger-dark: #dc2626;
        --info: #2563eb;
        --info-dark: #1d4ed8;
        --bg: #f8fafc;
        --card: #ffffff;
        --text: #0f172a;
        --muted: #64748b;
        --border: #e2e8f0;
        --shadow: 0 10px 30px rgba(15, 23, 42, 0.08);
        --radius: 18px;
        --warning-bg: #fef9c3;
        --warning-text: #854d0e;
        --danger-bg: #fee2e2;
        --danger-text: #991b1b;
        --success-bg: #dcfce7;
        --success-text: #166534;
        --info-bg: #e0f2fe;
        --info-text: #0c4a6e;
        --cancel-bg: #f3e8ff;
        --cancel-text: #6b21a8;
    }

    .sale-page {
        padding: 20px;
    }

    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 18px;
        gap: 16px;
        flex-wrap: wrap;
    }

    .page-title {
        margin: 0;
        font-size: 30px;
        font-weight: 800;
        color: var(--text);
    }

    .page-subtitle {
        margin: 8px 0 0;
        color: var(--muted);
        font-size: 15px;
    }

    .flash {
        padding: 14px 16px;
        border-radius: 14px;
        margin-bottom: 16px;
        font-weight: 700;
        box-shadow: 0 8px 18px rgba(15, 23, 42, 0.05);
    }

    .flash-success {
        background: linear-gradient(135deg, #dcfce7, #bbf7d0);
        color: #166534;
        border: 1px solid #86efac;
    }

    .flash-error {
        background: linear-gradient(135deg, #fee2e2, #fecaca);
        color: #991b1b;
        border: 1px solid #fca5a5;
    }

    .card {
        background: var(--card);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        box-shadow: var(--shadow);
        padding: 20px;
        overflow: hidden;
    }

    .table-wrap {
        width: 100%;
        overflow-x: auto;
    }

    .modern-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 1180px;
    }

    .modern-table thead th {
        background: #f1f5f9;
        color: #334155;
        text-align: left;
        padding: 14px 12px;
        font-size: 13px;
        font-weight: 800;
        border-bottom: 1px solid var(--border);
        white-space: nowrap;
    }

    .modern-table tbody td {
        padding: 14px 12px;
        border-bottom: 1px solid #eef2f7;
        vertical-align: middle;
        color: #1e293b;
        font-size: 14px;
    }

    .modern-table tbody tr:hover {
        background: #f8fffb;
        transition: 0.2s ease;
    }

    .id-badge {
        display: inline-block;
        background: #dcfce7;
        color: #166534;
        padding: 6px 10px;
        border-radius: 999px;
        font-size: 13px;
        font-weight: 700;
    }

    .price {
        font-weight: 800;
        color: var(--primary-dark);
        white-space: nowrap;
    }

    .note-empty {
        color: var(--muted);
        font-style: italic;
        white-space: nowrap;
    }

    .badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 11px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 800;
        white-space: nowrap;
    }

    .badge-pending {
        background: var(--warning-bg);
        color: var(--warning-text);
    }

    .badge-approved {
        background: var(--success-bg);
        color: var(--success-text);
    }

    .badge-rejected {
        background: var(--danger-bg);
        color: var(--danger-text);
    }

    .badge-cancelled {
        background: var(--cancel-bg);
        color: var(--cancel-text);
    }

    .badge-seller-waiting {
        background: var(--info-bg);
        color: var(--info-text);
    }

    .action-group {
        display: flex;
        gap: 6px;
        flex-wrap: nowrap;
        align-items: center;
    }

    .btn-sm {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        border: none;
        cursor: pointer;
        padding: 9px 12px;
        border-radius: 11px;
        font-size: 12px;
        font-weight: 800;
        transition: 0.2s ease;
        color: #fff;
        white-space: nowrap;
        line-height: 1.2;
        min-width: 78px;
    }

    .btn-approve {
        background: linear-gradient(135deg, var(--primary), var(--primary-dark));
        box-shadow: 0 8px 20px rgba(34, 197, 94, 0.22);
    }

    .btn-reject {
        background: linear-gradient(135deg, var(--danger), var(--danger-dark));
        box-shadow: 0 8px 20px rgba(239, 68, 68, 0.20);
    }

    .btn-cancel {
        background: linear-gradient(135deg, var(--danger), var(--danger-dark));
        box-shadow: 0 8px 20px rgba(239, 68, 68, 0.20);
    }

    .btn-invoice {
        background: linear-gradient(135deg, var(--info), var(--info-dark));
        box-shadow: 0 8px 20px rgba(37, 99, 235, 0.20);
    }

    .btn-sm:hover {
        transform: translateY(-1px);
        opacity: 0.95;
        color: #fff;
    }

    .col-customer { min-width: 140px; }
    .col-seller { min-width: 170px; }
    .col-status { min-width: 140px; }
    .col-price { min-width: 120px; }
    .col-note { min-width: 170px; }
    .col-date { min-width: 170px; }
    .col-invoice { min-width: 130px; }
    .col-action { min-width: 180px; }

    .empty-state {
        text-align: center;
        padding: 56px 20px;
    }

    .empty-icon {
        font-size: 56px;
        margin-bottom: 12px;
    }

    .empty-state h3 {
        margin: 0 0 10px;
        font-size: 24px;
        color: var(--text);
    }

    .empty-state p {
        margin: 0;
        color: var(--muted);
        font-size: 15px;
    }

    @media (max-width: 768px) {
        .sale-page {
            padding: 14px;
        }

        .page-title {
            font-size: 25px;
        }

        .card {
            padding: 14px;
        }

        .modern-table {
            min-width: 1080px;
        }

        .modern-table thead th,
        .modern-table tbody td {
            padding: 12px 10px;
            font-size: 13px;
        }

        .btn-sm {
            padding: 8px 10px;
            min-width: 72px;
            font-size: 11px;
        }

        .badge {
            font-size: 11px;
            padding: 6px 10px;
        }
    }
</style>

<div class="sale-page">
    <div class="page-header">
        <div>
            <h1 class="page-title">Danh sách đơn mua</h1>
            <p class="page-subtitle">Theo dõi đơn hàng, trạng thái duyệt và hóa đơn một cách trực quan.</p>
        </div>
    </div>

    <?php if (!empty($_SESSION['success'])): ?>
        <div class="flash flash-success">
            <?= htmlspecialchars($_SESSION['success']) ?>
        </div>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>

    <?php if (!empty($_SESSION['error'])): ?>
        <div class="flash flash-error">
            <?= htmlspecialchars($_SESSION['error']) ?>
        </div>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

    <div class="card">
        <?php if (empty($sales)): ?>
            <div class="empty-state">
                <div class="empty-icon">🧾</div>
                <h3>Chưa có đơn hàng nào</h3>
                <p>Hiện chưa có đơn nào được tạo.</p>
            </div>
        <?php else: ?>
            <div class="table-wrap">
                <table class="modern-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th class="col-customer">Khách hàng</th>
                            <th class="col-seller">Người bán</th>
                            <th class="col-status">Trạng thái</th>
                            <th class="col-price">Tổng tiền</th>
                            <th class="col-note">Ghi chú</th>
                            <th class="col-date">Ngày tạo</th>
                            <th class="col-invoice">Hóa đơn</th>
                            <th class="col-action">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($sales as $row): ?>
                            <tr>
                                <td>
                                    <span class="id-badge">#<?= (int)$row['id'] ?></span>
                                </td>

                                <td class="col-customer">
                                    <?= htmlspecialchars($row['customer_name'] ?: $row['customer_user_name'] ?: '---') ?>
                                </td>

                                <td class="col-seller">
                                    <?php if (($row['status'] ?? '') === 'approved'): ?>
                                        <?= htmlspecialchars($row['seller_name'] ?? '---') ?>
                                    <?php elseif (($row['status'] ?? '') === 'rejected'): ?>
                                        <?= htmlspecialchars($row['seller_name'] ?? 'Quản trị viên') ?>
                                    <?php elseif (($row['status'] ?? '') === 'cancelled'): ?>
                                        <span class="note-empty">Đơn đã hủy</span>
                                    <?php else: ?>
                                        <span class="badge badge-seller-waiting">Chờ quản trị duyệt</span>
                                    <?php endif; ?>
                                </td>

                                <td class="col-status">
                                    <?php if (($row['status'] ?? '') === 'approved'): ?>
                                        <span class="badge badge-approved">Đã duyệt</span>
                                    <?php elseif (($row['status'] ?? '') === 'rejected'): ?>
                                        <span class="badge badge-rejected">Đã từ chối</span>
                                    <?php elseif (($row['status'] ?? '') === 'cancelled'): ?>
                                        <span class="badge badge-cancelled">Đã hủy</span>
                                    <?php else: ?>
                                        <span class="badge badge-pending">Chờ duyệt</span>
                                    <?php endif; ?>
                                </td>

                                <td class="price col-price">
                                    <?= number_format((float)$row['total_amount'], 0, ',', '.') ?> đ
                                </td>

                                <td class="col-note">
                                    <?php if (!empty($row['note'])): ?>
                                        <?= htmlspecialchars($row['note']) ?>
                                    <?php else: ?>
                                        <span class="note-empty">Không có ghi chú</span>
                                    <?php endif; ?>
                                </td>

                                <td class="col-date">
                                    <?= htmlspecialchars($row['created_at']) ?>
                                </td>

                                <td class="col-invoice">
                                    <?php if (($row['status'] ?? '') === 'approved'): ?>
                                        <a
                                            href="/pharmacy/public/sale/invoice?id=<?= (int)$row['id'] ?>"
                                            class="btn-sm btn-invoice"
                                        >
                                            Hóa đơn
                                        </a>
                                    <?php else: ?>
                                        <span class="note-empty">Chưa có</span>
                                    <?php endif; ?>
                                </td>

                                <td class="col-action">
                                    <?php if (($user['role'] ?? '') === 'admin'): ?>
                                        <?php if (($row['status'] ?? '') === 'pending'): ?>
                                            <div class="action-group">
                                                <a
                                                    href="/pharmacy/public/sale/approve?id=<?= (int)$row['id'] ?>"
                                                    class="btn-sm btn-approve"
                                                    onclick="return confirm('Xác nhận duyệt đơn này?')"
                                                >
                                                    Duyệt
                                                </a>

                                                <a
                                                    href="/pharmacy/public/sale/reject?id=<?= (int)$row['id'] ?>"
                                                    class="btn-sm btn-reject"
                                                    onclick="return confirm('Xác nhận từ chối đơn này?')"
                                                >
                                                    Từ chối
                                                </a>
                                            </div>
                                        <?php else: ?>
                                            <span class="note-empty">Không có thao tác</span>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <?php if (($row['status'] ?? '') === 'pending'): ?>
                                            <div class="action-group">
                                                <a
                                                    href="/pharmacy/public/sale/cancel?id=<?= (int)$row['id'] ?>"
                                                    class="btn-sm btn-cancel"
                                                    onclick="return confirm('Bạn có chắc muốn hủy đơn hàng này không?')"
                                                >
                                                    Hủy đơn
                                                </a>
                                            </div>
                                        <?php elseif (($row['status'] ?? '') === 'approved'): ?>
                                            <span class="note-empty">Không có thao tác</span>
                                        <?php elseif (($row['status'] ?? '') === 'cancelled'): ?>
                                            <span class="note-empty" style="color:#6b21a8;font-weight:700;">Đã hủy đơn hàng</span>
                                        <?php elseif (($row['status'] ?? '') === 'rejected'): ?>
                                            <span class="note-empty">Đơn đã bị từ chối</span>
                                        <?php else: ?>
                                            <span class="note-empty">Không có thao tác</span>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>