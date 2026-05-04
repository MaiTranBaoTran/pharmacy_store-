<?php
$days = $days ?? (int)($_GET['days'] ?? 30);
$rows = $rows ?? []; // danh sách sắp hết hạn
$expiredRows = $expiredRows ?? []; // danh sách đã hết hạn

$expiredCount = $expiredCount ?? null;
$expiring7Count = $expiring7Count ?? null;
$expiring30Count = $expiring30Count ?? null;
$validCount = $validCount ?? null;

/*
|------------------------------------------------------------
| Dự phòng nếu controller chưa truyền số đếm
|------------------------------------------------------------
*/
if ($expiredCount === null) {
    $expiredCount = count($expiredRows);
}

if ($expiring7Count === null || $expiring30Count === null) {
    $expiring7Count = 0;
    $expiring30Count = 0;

    foreach ($rows as $row) {
        $diffDays = isset($row['days_left'])
            ? (int)$row['days_left']
            : (int)((strtotime($row['expiry_date'] ?? '') - strtotime(date('Y-m-d'))) / 86400);

        if ($diffDays <= 7) {
            $expiring7Count++;
        }

        if ($diffDays <= 30) {
            $expiring30Count++;
        }
    }
}

if ($validCount === null) {
    $validCount = 0;
}
?>

<div class="alert-page">
    <div class="page-header">
        <div>
            <h2>⚠️ Cảnh báo: Thuốc sắp hết hạn</h2>
            <p>Theo dõi các lô thuốc sắp hết hạn để xử lý kịp thời và giảm thất thoát.</p>
        </div>
    </div>

    <div class="summary-grid">
        <div class="summary-card expired">
            <div class="summary-icon">⛔</div>
            <div>
                <div class="summary-label">Đã hết hạn</div>
                <div class="summary-value"><?= (int)$expiredCount ?></div>
            </div>
        </div>

        <div class="summary-card warning">
            <div class="summary-icon">🔥</div>
            <div>
                <div class="summary-label">≤ 7 ngày</div>
                <div class="summary-value"><?= (int)$expiring7Count ?></div>
            </div>
        </div>

        <div class="summary-card soon">
            <div class="summary-icon">⏳</div>
            <div>
                <div class="summary-label">≤ 30 ngày</div>
                <div class="summary-value"><?= (int)$expiring30Count ?></div>
            </div>
        </div>

        <div class="summary-card safe">
            <div class="summary-icon">✅</div>
            <div>
                <div class="summary-label">Còn hạn</div>
                <div class="summary-value"><?= (int)$validCount ?></div>
            </div>
        </div>
    </div>

    <div class="filter-card">
        <form method="GET" action="/pharmacy/public/alert/expiring" class="filter-form">
            <div class="form-group">
                <label for="days">Sắp hết hạn trong (ngày)</label>
                <input
                    type="number"
                    name="days"
                    id="days"
                    min="1"
                    value="<?= (int)$days ?>"
                    required
                >
            </div>

            <button type="submit" class="btn-filter">Lọc</button>
        </form>
    </div>

    <div class="table-card danger-card">
        <div class="table-header expired-header">
            <h3>Danh sách lô thuốc đã hết hạn</h3>
        </div>

        <?php if (empty($expiredRows)): ?>
            <div class="empty-box expired-empty">
                <div class="empty-icon">🎉</div>
                <p>Không có lô thuốc nào đã hết hạn.</p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="alert-table">
                    <thead>
                        <tr>
                            <th>ID lô</th>
                            <th>Tên thuốc</th>
                            <th>Đơn vị</th>
                            <th>Số lượng</th>
                            <th>Hạn sử dụng</th>
                            <th>Quá hạn</th>
                            <th>Trạng thái</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($expiredRows as $row): ?>
                            <?php
                                $diffDays = isset($row['days_left'])
                                    ? abs((int)$row['days_left'])
                                    : max(
                                        1,
                                        (int)((strtotime(date('Y-m-d')) - strtotime($row['expiry_date'] ?? '')) / 86400)
                                    );
                            ?>
                            <tr>
                                <td><?= htmlspecialchars($row['batch_id'] ?? $row['id'] ?? '---') ?></td>
                                <td class="medicine-name"><?= htmlspecialchars($row['medicine_name'] ?? $row['name'] ?? 'Không rõ') ?></td>
                                <td><?= htmlspecialchars($row['unit'] ?? '---') ?></td>
                                <td><?= (int)($row['quantity'] ?? 0) ?></td>
                                <td><?= htmlspecialchars($row['expiry_date'] ?? '---') ?></td>
                                <td>
                                    <span class="days-text expired-days">
                                        Quá hạn <?= $diffDays ?> ngày
                                    </span>
                                </td>
                                <td>
                                    <span class="status-badge expired">Đã hết hạn</span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>

    <div class="table-card">
        <div class="table-header">
            <h3>Danh sách lô thuốc sắp hết hạn trong <?= (int)$days ?> ngày</h3>
        </div>

        <?php if (empty($rows)): ?>
            <div class="empty-box">
                <div class="empty-icon">✅</div>
                <p>Không có lô thuốc nào sắp hết hạn trong khoảng thời gian này.</p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="alert-table">
                    <thead>
                        <tr>
                            <th>ID lô</th>
                            <th>Tên thuốc</th>
                            <th>Đơn vị</th>
                            <th>Số lượng</th>
                            <th>Hạn sử dụng</th>
                            <th>Số ngày còn lại</th>
                            <th>Trạng thái</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($rows as $row): ?>
                            <?php
                                $diffDays = isset($row['days_left'])
                                    ? (int)$row['days_left']
                                    : (int)((strtotime($row['expiry_date'] ?? '') - strtotime(date('Y-m-d'))) / 86400);

                                if ($diffDays <= 0) {
                                    $statusClass = 'warning';
                                    $statusText = 'Hết hạn hôm nay';
                                    $daysTextClass = 'expired-days';
                                    $daysText = 'Hết hạn hôm nay';
                                } elseif ($diffDays <= 7) {
                                    $statusClass = 'warning';
                                    $statusText = 'Rất gấp';
                                    $daysTextClass = 'warning-days';
                                    $daysText = 'Còn ' . $diffDays . ' ngày';
                                } else {
                                    $statusClass = 'soon';
                                    $statusText = 'Sắp hết hạn';
                                    $daysTextClass = 'soon-days';
                                    $daysText = 'Còn ' . $diffDays . ' ngày';
                                }
                            ?>
                            <tr>
                                <td><?= htmlspecialchars($row['batch_id'] ?? $row['id'] ?? '---') ?></td>
                                <td class="medicine-name"><?= htmlspecialchars($row['medicine_name'] ?? $row['name'] ?? 'Không rõ') ?></td>
                                <td><?= htmlspecialchars($row['unit'] ?? '---') ?></td>
                                <td><?= (int)($row['quantity'] ?? 0) ?></td>
                                <td><?= htmlspecialchars($row['expiry_date'] ?? '---') ?></td>
                                <td>
                                    <span class="days-text <?= $daysTextClass ?>">
                                        <?= htmlspecialchars($daysText) ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="status-badge <?= $statusClass ?>">
                                        <?= $statusText ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<style>
.alert-page {
    padding: 10px 8px 30px;
}

.page-header {
    margin-bottom: 22px;
}

.page-header h2 {
    margin: 0 0 8px;
    font-size: 40px;
    font-weight: 800;
    color: #1f2937;
}

.page-header p {
    margin: 0;
    color: #6b7280;
    font-size: 16px;
}

.summary-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(180px, 1fr));
    gap: 16px;
    margin-bottom: 22px;
}

.summary-card {
    background: #fff;
    border-radius: 18px;
    padding: 18px;
    box-shadow: 0 8px 20px rgba(15, 23, 42, 0.08);
    display: flex;
    align-items: center;
    gap: 14px;
}

.summary-icon {
    width: 52px;
    height: 52px;
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
    background: #f3f4f6;
}

.summary-label {
    color: #6b7280;
    font-size: 14px;
    margin-bottom: 4px;
}

.summary-value {
    font-size: 28px;
    font-weight: 800;
    color: #111827;
}

.summary-card.expired { border-left: 5px solid #ef4444; }
.summary-card.warning { border-left: 5px solid #f97316; }
.summary-card.soon { border-left: 5px solid #eab308; }
.summary-card.safe { border-left: 5px solid #22c55e; }

.filter-card,
.table-card {
    background: #fff;
    border-radius: 18px;
    box-shadow: 0 8px 20px rgba(15, 23, 42, 0.08);
    overflow: hidden;
}

.filter-card {
    padding: 20px;
    margin-bottom: 22px;
}

.filter-form {
    display: flex;
    align-items: end;
    gap: 14px;
    flex-wrap: wrap;
}

.form-group {
    display: flex;
    flex-direction: column;
    min-width: 260px;
}

.form-group label {
    margin-bottom: 8px;
    font-size: 15px;
    font-weight: 700;
    color: #1f2937;
}

.form-group input {
    height: 50px;
    border: 1px solid #d1d5db;
    border-radius: 12px;
    padding: 0 14px;
    font-size: 16px;
    background: #f9fafb;
    outline: none;
}

.form-group input:focus {
    border-color: #22c55e;
    background: #fff;
    box-shadow: 0 0 0 4px rgba(34, 197, 94, 0.12);
}

.btn-filter {
    height: 50px;
    padding: 0 22px;
    border: none;
    border-radius: 12px;
    background: #2563eb;
    color: #fff;
    font-size: 16px;
    font-weight: 700;
    cursor: pointer;
}

.table-card {
    margin-bottom: 22px;
}

.table-header {
    padding: 18px 20px;
    border-bottom: 1px solid #eef2f7;
    background: #f9fafb;
}

.expired-header {
    background: #fff1f2;
    border-bottom: 1px solid #fecdd3;
}

.table-header h3 {
    margin: 0;
    font-size: 22px;
    color: #1f2937;
}

.table-responsive {
    overflow-x: auto;
}

.alert-table {
    width: 100%;
    border-collapse: collapse;
}

.alert-table thead {
    background: linear-gradient(135deg, #22c55e, #16a34a);
    color: #fff;
}

.danger-card .alert-table thead {
    background: linear-gradient(135deg, #ef4444, #dc2626);
}

.alert-table th {
    text-align: left;
    padding: 16px 18px;
    font-size: 15px;
    font-weight: 700;
    white-space: nowrap;
}

.alert-table td {
    padding: 16px 18px;
    border-bottom: 1px solid #eef2f7;
    font-size: 15px;
    color: #1f2937;
}

.alert-table tbody tr:hover {
    background: #f9fefb;
}

.danger-card .alert-table tbody tr:hover {
    background: #fff7f7;
}

.medicine-name {
    font-weight: 700;
}

.status-badge {
    display: inline-block;
    padding: 8px 12px;
    border-radius: 999px;
    font-size: 14px;
    font-weight: 700;
    min-width: 110px;
    text-align: center;
}

.status-badge.expired {
    background: #fee2e2;
    color: #b91c1c;
}

.status-badge.warning {
    background: #ffedd5;
    color: #c2410c;
}

.status-badge.soon {
    background: #fef3c7;
    color: #a16207;
}

.status-badge.safe {
    background: #dcfce7;
    color: #166534;
}

.days-text {
    font-weight: 700;
    white-space: nowrap;
}

.expired-days {
    color: #dc2626;
}

.warning-days {
    color: #ea580c;
}

.soon-days {
    color: #a16207;
}

.safe-days {
    color: #16a34a;
}

.empty-box {
    padding: 36px 24px;
    text-align: center;
    color: #166534;
}

.expired-empty {
    color: #b91c1c;
}

.empty-icon {
    font-size: 42px;
    margin-bottom: 10px;
}

.empty-box p {
    margin: 0;
    font-size: 18px;
    font-weight: 600;
}

@media (max-width: 992px) {
    .summary-grid {
        grid-template-columns: 1fr 1fr;
    }

    .page-header h2 {
        font-size: 32px;
    }
}

@media (max-width: 640px) {
    .summary-grid {
        grid-template-columns: 1fr;
    }

    .btn-filter {
        width: 100%;
    }

    .form-group {
        min-width: 100%;
    }
}
</style>