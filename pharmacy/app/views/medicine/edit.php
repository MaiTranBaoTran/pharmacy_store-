<?php
$title = 'Chỉnh sửa thuốc';
$medicine = $medicine ?? null;
$batch = $batch ?? null;
?>

<div class="medicine-create-page">
    <div class="page-head">
        <div class="page-icon">✏️</div>
        <div>
            <h1>Chỉnh sửa thuốc</h1>
            <p>Cập nhật lại thông tin thuốc trong danh mục nhanh chóng, rõ ràng và chuyên nghiệp hơn.</p>
        </div>
    </div>

    <?php if (!empty($error)): ?>
        <div class="alert-box error-box"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <?php if ($medicine): ?>
        <div class="medicine-form-card">
            <form method="POST" action="/pharmacy/public/medicine/edit">
                <input type="hidden" name="id" value="<?= (int)$medicine['id'] ?>">
                <input type="hidden" name="batch_id" value="<?= (int)($batch['id'] ?? 0) ?>">

                <div class="form-group">
                    <label for="name">Tên thuốc</label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        placeholder="Ví dụ: Paracetamol 500mg"
                        value="<?= htmlspecialchars($_POST['name'] ?? $medicine['name']) ?>"
                        required
                    >
                    <small>Nhập tên thuốc đầy đủ, rõ ràng để dễ quản lý.</small>
                </div>

                <div class="form-group">
                    <label for="unit">Đơn vị</label>
                    <input
                        type="text"
                        id="unit"
                        name="unit"
                        placeholder="Ví dụ: Hộp, Vỉ, Chai"
                        value="<?= htmlspecialchars($_POST['unit'] ?? $medicine['unit']) ?>"
                        required
                    >
                    <small>Đơn vị tính của thuốc khi lưu kho hoặc bán ra.</small>
                </div>

                <div class="form-group">
                    <label for="price">Giá bán</label>
                    <input
                        type="number"
                        id="price"
                        name="price"
                        placeholder="Ví dụ: 25000"
                        min="0"
                        step="1000"
                        value="<?= htmlspecialchars($_POST['price'] ?? $medicine['price']) ?>"
                        required
                    >
                    <small>Nhập giá bán theo đơn vị VNĐ.</small>
                </div>

                <div class="form-group">
                    <label for="stock_quantity">Số lượng tồn kho</label>
                    <input
                        type="number"
                        id="stock_quantity"
                        name="stock_quantity"
                        placeholder="Ví dụ: 100"
                        min="0"
                        step="1"
                        value="<?= htmlspecialchars($_POST['stock_quantity'] ?? ($batch['quantity'] ?? 0)) ?>"
                        required
                    >
                    <small>Số lượng thuốc hiện có trong lô đang chỉnh sửa.</small>
                </div>

                <div class="form-group">
                    <label for="expiry_date">Hạn sử dụng lô</label>
                    <input
                        type="date"
                        id="expiry_date"
                        name="expiry_date"
                        value="<?= htmlspecialchars($_POST['expiry_date'] ?? ($batch['expiry_date'] ?? '')) ?>"
                        required
                    >
                    <small>Cập nhật hạn sử dụng của lô thuốc hiện tại.</small>
                </div>

                <div class="form-group">
                    <label for="import_price">Giá nhập lô</label>
                    <input
                        type="number"
                        id="import_price"
                        name="import_price"
                        placeholder="Ví dụ: 18000"
                        min="0"
                        step="1000"
                        value="<?= htmlspecialchars($_POST['import_price'] ?? ($batch['import_price'] ?? 0)) ?>"
                        required
                    >
                    <small>Giá nhập tương ứng với lô thuốc hiện tại.</small>
                </div>

                <div class="form-group">
                    <label for="description">Mô tả thuốc</label>
                    <textarea
                        id="description"
                        name="description"
                        rows="4"
                        placeholder="Ví dụ: Thuốc giảm đau, hạ sốt, thường dùng cho các triệu chứng cảm cúm..."
                    ><?= htmlspecialchars($_POST['description'] ?? ($medicine['description'] ?? '')) ?></textarea>
                    <small>Mô tả ngắn gọn về thuốc để người dùng dễ tham khảo.</small>
                </div>

                <div class="form-group">
                    <label for="uses">Công dụng</label>
                    <textarea
                        id="uses"
                        name="uses"
                        rows="4"
                        placeholder="Ví dụ: Giảm đau đầu, hạ sốt, giảm đau cơ, đau răng..."
                    ><?= htmlspecialchars($_POST['uses'] ?? ($medicine['uses'] ?? '')) ?></textarea>
                    <small>Nêu rõ công dụng chính của thuốc.</small>
                </div>

                <div class="form-group">
                    <label for="dosage">Cách dùng</label>
                    <textarea
                        id="dosage"
                        name="dosage"
                        rows="4"
                        placeholder="Ví dụ: Uống 1 viên/lần, ngày 2-3 lần sau khi ăn..."
                    ><?= htmlspecialchars($_POST['dosage'] ?? ($medicine['dosage'] ?? '')) ?></textarea>
                    <small>Hướng dẫn sử dụng cơ bản để hiển thị ở phần chi tiết thuốc.</small>
                </div>

                <div class="form-group">
                    <label for="note">Lưu ý</label>
                    <textarea
                        id="note"
                        name="note"
                        rows="4"
                        placeholder="Ví dụ: Không dùng quá liều, tránh dùng cho người dị ứng với thành phần thuốc..."
                    ><?= htmlspecialchars($_POST['note'] ?? ($medicine['note'] ?? '')) ?></textarea>
                    <small>Các cảnh báo hoặc lưu ý quan trọng khi sử dụng thuốc.</small>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn-save">Lưu cập nhật</button>
                    <a href="/pharmacy/public/medicine/index" class="btn-back">Quay lại danh sách</a>
                </div>
            </form>
        </div>
    <?php else: ?>
        <div class="alert-box error-box">Không tìm thấy thông tin thuốc để chỉnh sửa.</div>
    <?php endif; ?>
</div>

<style>
.medicine-create-page{
    max-width:860px;
    margin:0 auto;
    padding:6px 0 24px;
}

.page-head{
    display:flex;
    align-items:flex-start;
    gap:18px;
    margin-bottom:24px;
}

.page-icon{
    width:56px;
    height:56px;
    border-radius:18px;
    background:linear-gradient(135deg, #dbeafe, #bfdbfe);
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:30px;
    box-shadow:0 10px 20px rgba(59,130,246,.14);
    flex-shrink:0;
}

.page-head h1{
    margin:0 0 8px;
    font-size:48px;
    line-height:1.05;
    font-weight:900;
    color:#0f172a;
    letter-spacing:-1px;
}

.page-head p{
    margin:0;
    color:#64748b;
    font-size:17px;
    line-height:1.7;
}

.alert-box{
    padding:14px 16px;
    border-radius:14px;
    margin-bottom:18px;
    font-weight:700;
}

.error-box{
    background:#fee2e2;
    color:#b91c1c;
    border:1px solid #fecaca;
}

.medicine-form-card{
    background:linear-gradient(180deg, #ffffff 0%, #f8fbff 100%);
    border:1px solid #e2e8f0;
    border-radius:28px;
    padding:34px 36px;
    box-shadow:0 14px 30px rgba(15,23,42,.07);
}

.form-group{
    margin-bottom:24px;
}

.form-group label{
    display:block;
    font-size:18px;
    font-weight:800;
    color:#0f172a;
    margin-bottom:10px;
}

.form-group input,
.form-group textarea{
    width:100%;
    border:1.5px solid #dbe3ef;
    border-radius:18px;
    padding:16px 18px;
    font-size:17px;
    color:#0f172a;
    background:#fff;
    outline:none;
    transition:.2s ease;
    font-family:inherit;
}

.form-group input{
    height:62px;
}

.form-group textarea{
    min-height:120px;
    resize:vertical;
    line-height:1.7;
}

.form-group input:focus,
.form-group textarea:focus{
    border-color:#60a5fa;
    box-shadow:0 0 0 4px rgba(96,165,250,.14);
}

.form-group small{
    display:block;
    margin-top:10px;
    color:#64748b;
    font-size:15px;
    line-height:1.6;
}

.form-actions{
    display:flex;
    gap:14px;
    flex-wrap:wrap;
    margin-top:12px;
}

.btn-save,
.btn-back{
    display:inline-flex;
    align-items:center;
    justify-content:center;
    height:58px;
    padding:0 24px;
    border-radius:18px;
    font-size:18px;
    font-weight:800;
    text-decoration:none;
    transition:.2s ease;
}

.btn-save{
    background:linear-gradient(135deg, #2563eb, #1d4ed8);
    color:#fff;
    border:none;
    box-shadow:0 12px 22px rgba(37,99,235,.18);
    cursor:pointer;
}

.btn-save:hover{
    transform:translateY(-2px);
}

.btn-back{
    background:#f8fafc;
    color:#1e3a5f;
    border:1px solid #dbe3ef;
}

.btn-back:hover{
    background:#f1f5f9;
    color:#1e3a5f;
}

@media (max-width: 768px){
    .page-head{
        flex-direction:column;
        gap:14px;
    }

    .page-head h1{
        font-size:36px;
    }

    .medicine-form-card{
        padding:24px 18px;
        border-radius:22px;
    }

    .form-group input{
        height:56px;
        font-size:16px;
    }

    .form-group textarea{
        font-size:16px;
    }

    .btn-save,
    .btn-back{
        width:100%;
    }
}
</style>