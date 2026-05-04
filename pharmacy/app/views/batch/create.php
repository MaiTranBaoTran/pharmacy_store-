<?php
$medicines = $medicines ?? [];
?>

<div class="batch-page">
    <div class="page-header">
        <div>
            <h2>📦 Nhập kho thuốc</h2>
            <p>Thêm lô thuốc mới vào kho với số lượng, giá nhập và hạn sử dụng.</p>
        </div>
    </div>

    <div class="batch-card">
        <form method="POST" action="/pharmacy/public/batch/create" class="batch-form">
            <div class="form-group">
                <label for="medicine_id">Thuốc</label>
                <select name="medicine_id" id="medicine_id" required>
                    <option value="">-- Chọn thuốc --</option>
                    <?php foreach ($medicines as $m): ?>
                        <option value="<?= (int)$m['id'] ?>">
                            <?= htmlspecialchars($m['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label for="quantity">Số lượng</label>
                    <input
                        type="number"
                        name="quantity"
                        id="quantity"
                        min="1"
                        placeholder="Nhập số lượng"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="import_price">Giá nhập</label>
                    <input
                        type="number"
                        step="0.01"
                        min="0.01"
                        name="import_price"
                        id="import_price"
                        placeholder="Nhập giá nhập"
                        required
                    >
                </div>
            </div>

            <div class="form-group">
                <label for="expiry_date">Hạn sử dụng</label>
                <input
                    type="date"
                    name="expiry_date"
                    id="expiry_date"
                    required
                >
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-submit">Nhập kho</button>
                <a href="/pharmacy/public/medicine/index" class="btn-back">Quay lại danh sách thuốc</a>
            </div>
        </form>
    </div>
</div>

<style>
.batch-page {
    padding: 10px 8px 30px;
}

.page-header {
    margin-bottom: 24px;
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

.batch-card {
    max-width: 760px;
    background: #ffffff;
    border-radius: 20px;
    box-shadow: 0 10px 24px rgba(15, 23, 42, 0.08);
    padding: 28px;
}

.batch-form {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.form-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 18px;
}

.form-group {
    display: flex;
    flex-direction: column;
}

.form-group label {
    margin-bottom: 10px;
    font-size: 17px;
    font-weight: 700;
    color: #1f2937;
}

.form-group input,
.form-group select {
    height: 52px;
    border: 1px solid #d1d5db;
    border-radius: 14px;
    padding: 0 14px;
    font-size: 16px;
    background: #f9fafb;
    color: #111827;
    outline: none;
    transition: all 0.2s ease;
}

.form-group input:focus,
.form-group select:focus {
    border-color: #22c55e;
    background: #ffffff;
    box-shadow: 0 0 0 4px rgba(34, 197, 94, 0.12);
}

.form-actions {
    display: flex;
    gap: 14px;
    flex-wrap: wrap;
    margin-top: 6px;
}

.btn-submit,
.btn-back {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    height: 50px;
    padding: 0 22px;
    border-radius: 12px;
    text-decoration: none;
    font-size: 16px;
    font-weight: 700;
    transition: 0.2s ease;
}

.btn-submit {
    border: none;
    background: linear-gradient(135deg, #22c55e, #16a34a);
    color: #fff;
    cursor: pointer;
    box-shadow: 0 8px 18px rgba(34, 197, 94, 0.22);
}

.btn-submit:hover {
    transform: translateY(-1px);
    opacity: 0.96;
}

.btn-back {
    background: #eef2ff;
    color: #1d4ed8;
}

.btn-back:hover {
    background: #dbeafe;
}

@media (max-width: 768px) {
    .page-header h2 {
        font-size: 32px;
    }

    .batch-card {
        padding: 20px;
    }

    .form-grid {
        grid-template-columns: 1fr;
    }

    .btn-submit,
    .btn-back {
        width: 100%;
    }
}
</style>