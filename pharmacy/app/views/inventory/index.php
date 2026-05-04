<?php
$medicines = $medicines ?? [];
?>

<div class="inventory-page">
    <div class="page-header">
        <div>
            <h2>📦 Tồn kho thuốc</h2>
            <p>Theo dõi số lượng thuốc hiện có trong kho một cách trực quan và rõ ràng.</p>
        </div>
    </div>

    <div class="summary-grid">
        <?php
        $totalItems = count($medicines);
        $totalStock = 0;
        $outOfStock = 0;

        foreach ($medicines as $m) {
            $stock = (int)($m['stock'] ?? 0);
            $totalStock += $stock;
            if ($stock <= 0) {
                $outOfStock++;
            }
        }
        ?>
        <div class="summary-card">
            <div class="summary-icon">💊</div>
            <div>
                <div class="summary-label">Tổng số thuốc</div>
                <div class="summary-value"><?= $totalItems ?></div>
            </div>
        </div>

        <div class="summary-card">
            <div class="summary-icon">📦</div>
            <div>
                <div class="summary-label">Tổng tồn kho</div>
                <div class="summary-value"><?= $totalStock ?></div>
            </div>
        </div>

        <div class="summary-card danger">
            <div class="summary-icon">⚠️</div>
            <div>
                <div class="summary-label">Hết hàng</div>
                <div class="summary-value"><?= $outOfStock ?></div>
            </div>
        </div>
    </div>

    <div class="table-card">
        <div class="table-header">
            <h3>Danh sách tồn kho</h3>
        </div>

        <div class="table-responsive">
            <table class="inventory-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Tên thuốc</th>
                        <th>Đơn vị</th>
                        <th>Tồn kho</th>
                        <th>Trạng thái</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($medicines)): ?>
                        <?php foreach ($medicines as $m): ?>
                            <?php $stock = (int)($m['stock'] ?? 0); ?>
                            <tr>
                                <td><?= (int)$m['id'] ?></td>
                                <td class="medicine-name"><?= htmlspecialchars($m['name']) ?></td>
                                <td><?= htmlspecialchars($m['unit']) ?></td>
                                <td class="stock-number"><?= $stock ?></td>
                                <td>
                                    <?php if ($stock <= 0): ?>
                                        <span class="status-badge out-stock">Hết hàng</span>
                                    <?php elseif ($stock <= 10): ?>
                                        <span class="status-badge low-stock">Sắp hết</span>
                                    <?php else: ?>
                                        <span class="status-badge in-stock">Còn hàng</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="empty-row">Chưa có dữ liệu tồn kho.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
.inventory-page {
    padding: 10px 8px 30px;
}

.page-header {
    margin-bottom: 22px;
}

.page-header h2 {
    margin: 0 0 8px;
    font-size: 42px;
    font-weight: 700;
    color: #1f2937;
}

.page-header p {
    margin: 0;
    color: #6b7280;
    font-size: 16px;
}

.summary-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(220px, 1fr));
    gap: 18px;
    margin-bottom: 24px;
}

.summary-card {
    background: #ffffff;
    border-radius: 18px;
    padding: 20px;
    box-shadow: 0 8px 20px rgba(15, 23, 42, 0.08);
    display: flex;
    align-items: center;
    gap: 16px;
}

.summary-card.danger {
    border-left: 5px solid #ef4444;
}

.summary-icon {
    width: 56px;
    height: 56px;
    border-radius: 14px;
    background: #dcfce7;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 28px;
}

.summary-label {
    color: #6b7280;
    font-size: 15px;
    margin-bottom: 4px;
}

.summary-value {
    font-size: 30px;
    font-weight: 700;
    color: #111827;
}

.table-card {
    background: #fff;
    border-radius: 18px;
    box-shadow: 0 8px 20px rgba(15, 23, 42, 0.08);
    overflow: hidden;
}

.table-header {
    padding: 18px 20px;
    border-bottom: 1px solid #eef2f7;
    background: #f9fafb;
}

.table-header h3 {
    margin: 0;
    font-size: 22px;
    color: #1f2937;
}

.table-responsive {
    overflow-x: auto;
}

.inventory-table {
    width: 100%;
    border-collapse: collapse;
}

.inventory-table thead {
    background: linear-gradient(135deg, #22c55e, #16a34a);
    color: #fff;
}

.inventory-table th {
    text-align: left;
    padding: 16px 18px;
    font-size: 15px;
    font-weight: 700;
    white-space: nowrap;
}

.inventory-table td {
    padding: 16px 18px;
    border-bottom: 1px solid #eef2f7;
    font-size: 15px;
    color: #1f2937;
    vertical-align: middle;
}

.inventory-table tbody tr:hover {
    background: #f9fefb;
}

.medicine-name {
    font-weight: 600;
}

.stock-number {
    font-weight: 700;
    color: #2563eb;
}

.status-badge {
    display: inline-block;
    padding: 8px 12px;
    border-radius: 999px;
    font-size: 14px;
    font-weight: 700;
    min-width: 88px;
    text-align: center;
}

.in-stock {
    background: #dcfce7;
    color: #166534;
}

.low-stock {
    background: #fef3c7;
    color: #b45309;
}

.out-stock {
    background: #fee2e2;
    color: #b91c1c;
}

.empty-row {
    text-align: center;
    color: #6b7280;
    padding: 24px !important;
}

@media (max-width: 992px) {
    .summary-grid {
        grid-template-columns: 1fr;
    }

    .page-header h2 {
        font-size: 32px;
    }
}
</style>