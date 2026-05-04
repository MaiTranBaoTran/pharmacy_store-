<?php
$medicines = $medicines ?? [];
$stockMap = $stockMap ?? [];
$keyword = $keyword ?? ($_GET['keyword'] ?? '');
$page = $page ?? 1;
$totalPages = $totalPages ?? 1;
?>

<div class="medicine-page">
    <div class="medicine-header">
        <div>
            <h1>Danh sách thuốc</h1>
            <p>Quản lý thông tin thuốc, đơn vị, giá bán, tồn kho và nội dung chi tiết của từng loại thuốc.</p>
        </div>

        <a href="/pharmacy/public/medicine/create" class="btn-add">
            <span>➕</span> Thêm thuốc
        </a>
    </div>

    <div class="search-box">
        <form method="GET" action="/pharmacy/public/medicine/index" class="search-form">
            <input
                type="text"
                name="keyword"
                placeholder="🔎 Tìm tên thuốc..."
                value="<?= htmlspecialchars($keyword) ?>"
            >
            <button type="submit">Tìm</button>
        </form>
    </div>

    <div class="table-wrap">
        <table class="medicine-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Tên thuốc</th>
                    <th>Đơn vị</th>
                    <th>Giá bán</th>
                    <th>Tồn kho</th>
                    <th>Mô tả</th>
                    <th>Công dụng</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($medicines)): ?>
                    <?php foreach ($medicines as $medicine): ?>
                        <?php
                            $stock = $stockMap[$medicine['id']] ?? 0;

                            $medicineData = [
                                'name' => $medicine['name'] ?? '',
                                'unit' => $medicine['unit'] ?? '',
                                'price' => number_format((float)($medicine['price'] ?? 0), 0, ',', '.') . ' đ',
                                'stock' => (int)$stock,
                                'description' => $medicine['description'] ?? 'Chưa có mô tả.',
                                'uses' => $medicine['uses'] ?? 'Chưa có thông tin công dụng.',
                                'dosage' => $medicine['dosage'] ?? 'Chưa có hướng dẫn sử dụng.',
                                'note' => $medicine['note'] ?? 'Chưa có lưu ý.'
                            ];
                        ?>
                        <tr>
                            <td><?= (int)$medicine['id'] ?></td>
                            <td class="name-cell"><?= htmlspecialchars($medicine['name']) ?></td>
                            <td><?= htmlspecialchars($medicine['unit']) ?></td>
                            <td class="price-cell"><?= number_format((float)$medicine['price'], 0, ',', '.') ?> đ</td>
                            <td>
                                <?php if ($stock > 0): ?>
                                    <span class="stock-badge in-stock"><?= (int)$stock ?></span>
                                <?php else: ?>
                                    <span class="stock-badge out-stock">Hết hàng</span>
                                <?php endif; ?>
                            </td>
                            <td class="desc-cell">
                                <?= htmlspecialchars(mb_strimwidth($medicine['description'] ?? 'Chưa có mô tả.', 0, 70, '...')) ?>
                            </td>
                            <td class="uses-cell">
                                <?= htmlspecialchars(mb_strimwidth($medicine['uses'] ?? 'Chưa có công dụng.', 0, 70, '...')) ?>
                            </td>
                            <td>
                                <div class="action-group">
                                    <button
                                        type="button"
                                        class="btn-action btn-view"
                                        onclick='openMedicineModal(<?= json_encode($medicineData, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>)'
                                    >
                                        👁 Chi tiết
                                    </button>

                                    <a href="/pharmacy/public/medicine/edit?id=<?= (int)$medicine['id'] ?>" class="btn-action btn-edit">
                                        ✏️ Sửa
                                    </a>

                                    <form method="POST" action="/pharmacy/public/medicine/delete" onsubmit="return confirm('Bạn có chắc muốn xóa thuốc này không?');">
                                        <input type="hidden" name="id" value="<?= (int)$medicine['id'] ?>">
                                        <button type="submit" class="btn-action btn-delete">🗑 Xóa</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="8">
                            <div class="empty-box">
                                <div class="empty-icon">💊</div>
                                <div>Không tìm thấy thuốc nào.</div>
                            </div>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <?php if ($totalPages > 1): ?>
            <div class="pagination-wrap">
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <a
                        class="page-btn <?= $i == $page ? 'active' : '' ?>"
                        href="/pharmacy/public/medicine/index?<?= http_build_query(['keyword' => $keyword, 'page' => $i]) ?>"
                    >
                        <?= $i ?>
                    </a>
                <?php endfor; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<div id="medicineDetailModal" class="medicine-modal">
    <div class="medicine-modal-content">
        <button type="button" class="medicine-modal-close" onclick="closeMedicineModal()">&times;</button>

        <div class="medicine-modal-head">
            <div class="modal-pill">Thông tin chi tiết</div>
            <h2 id="modalName"></h2>
        </div>

        <div class="modal-info-grid">
            <div class="modal-info-card">
                <span class="info-label">Đơn vị</span>
                <span class="info-value" id="modalUnit"></span>
            </div>
            <div class="modal-info-card">
                <span class="info-label">Giá bán</span>
                <span class="info-value price-value" id="modalPrice"></span>
            </div>
            <div class="modal-info-card">
                <span class="info-label">Tồn kho</span>
                <span class="info-value" id="modalStock"></span>
            </div>
        </div>

        <div class="modal-section">
            <h4>Mô tả</h4>
            <p id="modalDescription"></p>
        </div>

        <div class="modal-section">
            <h4>Công dụng</h4>
            <p id="modalUses"></p>
        </div>

        <div class="modal-section">
            <h4>Cách dùng</h4>
            <p id="modalDosage"></p>
        </div>

        <div class="modal-section">
            <h4>Lưu ý</h4>
            <p id="modalNote"></p>
        </div>
    </div>
</div>

<script>
function openMedicineModal(medicine) {
    document.getElementById('modalName').innerText = medicine.name || '';
    document.getElementById('modalUnit').innerText = medicine.unit || '';
    document.getElementById('modalPrice').innerText = medicine.price || '';
    document.getElementById('modalStock').innerText = medicine.stock ?? '';
    document.getElementById('modalDescription').innerText = medicine.description || '';
    document.getElementById('modalUses').innerText = medicine.uses || '';
    document.getElementById('modalDosage').innerText = medicine.dosage || '';
    document.getElementById('modalNote').innerText = medicine.note || '';

    document.getElementById('medicineDetailModal').classList.add('show');
    document.body.style.overflow = 'hidden';
}

function closeMedicineModal() {
    document.getElementById('medicineDetailModal').classList.remove('show');
    document.body.style.overflow = 'auto';
}

window.addEventListener('click', function(e) {
    const modal = document.getElementById('medicineDetailModal');
    if (e.target === modal) {
        closeMedicineModal();
    }
});

window.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeMedicineModal();
    }
});
</script>

<style>
.medicine-page{
    padding:6px 0 24px;
}

.medicine-header{
    display:flex;
    justify-content:space-between;
    align-items:flex-start;
    gap:18px;
    margin-bottom:24px;
    flex-wrap:wrap;
}

.medicine-header h1{
    margin:0 0 8px;
    font-size:58px;
    line-height:1;
    font-weight:900;
    color:#0f172a;
    letter-spacing:-1px;
}

.medicine-header p{
    margin:0;
    color:#64748b;
    font-size:18px;
    line-height:1.6;
    max-width:760px;
}

.btn-add{
    display:inline-flex;
    align-items:center;
    gap:10px;
    background:linear-gradient(135deg, #22c55e, #16a34a);
    color:#fff;
    padding:16px 22px;
    border-radius:18px;
    font-size:18px;
    font-weight:800;
    text-decoration:none;
    box-shadow:0 12px 22px rgba(34,197,94,.18);
    transition:.2s ease;
}

.btn-add:hover{
    color:#fff;
    transform:translateY(-2px);
}

.search-box{
    background:linear-gradient(180deg, #ffffff 0%, #f8fbff 100%);
    border:1px solid #e5eef8;
    border-radius:24px;
    padding:16px;
    margin-bottom:20px;
    box-shadow:0 8px 24px rgba(15,23,42,.05);
}

.search-form{
    display:grid;
    grid-template-columns:1fr 110px;
    gap:12px;
}

.search-form input{
    height:56px;
    border:1.5px solid #d9e2f1;
    border-radius:16px;
    padding:0 16px;
    font-size:17px;
    outline:none;
}

.search-form input:focus{
    border-color:#60a5fa;
    box-shadow:0 0 0 4px rgba(96,165,250,.12);
}

.search-form button{
    border:none;
    border-radius:16px;
    background:linear-gradient(135deg, #2563eb, #1d4ed8);
    color:#fff;
    font-size:18px;
    font-weight:800;
    cursor:pointer;
}

.table-wrap{
    background:#fff;
    border-radius:26px;
    overflow:hidden;
    box-shadow:0 12px 28px rgba(15,23,42,.08);
}

.medicine-table{
    width:100%;
    border-collapse:collapse;
    min-width:1300px;
}

.medicine-table thead th{
    background:linear-gradient(135deg, #22c55e, #16a34a);
    color:#fff;
    padding:18px 16px;
    text-align:left;
    font-size:17px;
    font-weight:800;
    white-space:nowrap;
}

.medicine-table tbody td{
    padding:18px 16px;
    border-bottom:1px solid #eef2f7;
    font-size:16px;
    color:#0f172a;
    vertical-align:top;
}

.medicine-table tbody tr:hover{
    background:#f8fbff;
}

.name-cell{
    font-weight:800;
    min-width:180px;
}

.price-cell{
    font-weight:800;
    white-space:nowrap;
    color:#dc2626;
}

.desc-cell,
.uses-cell{
    min-width:220px;
    color:#475569;
    line-height:1.6;
}

.stock-badge{
    display:inline-flex;
    align-items:center;
    justify-content:center;
    min-width:84px;
    padding:10px 14px;
    border-radius:999px;
    font-weight:800;
    font-size:15px;
    white-space:nowrap;
}

.in-stock{
    background:#d1fae5;
    color:#166534;
}

.out-stock{
    background:#fee2e2;
    color:#dc2626;
}

.action-group{
    display:flex;
    gap:10px;
    flex-wrap:wrap;
    min-width:240px;
}

.action-group form{
    margin:0;
}

.btn-action{
    display:inline-flex;
    align-items:center;
    justify-content:center;
    border:none;
    text-decoration:none;
    padding:10px 14px;
    border-radius:12px;
    font-weight:800;
    font-size:15px;
    cursor:pointer;
    transition:.2s ease;
}

.btn-view{
    background:#ede9fe;
    color:#6d28d9;
}

.btn-view:hover{
    background:#ddd6fe;
    color:#6d28d9;
}

.btn-edit{
    background:#dbeafe;
    color:#1d4ed8;
}

.btn-edit:hover{
    background:#bfdbfe;
    color:#1d4ed8;
}

.btn-delete{
    background:#fee2e2;
    color:#dc2626;
}

.btn-delete:hover{
    background:#fecaca;
}

.empty-box{
    padding:34px 10px;
    text-align:center;
    color:#64748b;
    font-weight:700;
}

.empty-icon{
    font-size:42px;
    margin-bottom:8px;
}

.pagination-wrap{
    display:flex;
    justify-content:center;
    gap:10px;
    padding:18px 16px 22px;
}

.page-btn{
    width:42px;
    height:42px;
    border-radius:12px;
    display:flex;
    align-items:center;
    justify-content:center;
    text-decoration:none;
    background:#f1f5f9;
    color:#0f172a;
    font-weight:800;
}

.page-btn.active{
    background:#2563eb;
    color:#fff;
}

/* MODAL */
.medicine-modal{
    position:fixed;
    inset:0;
    background:rgba(15,23,42,.55);
    display:none;
    align-items:center;
    justify-content:center;
    z-index:9999;
    padding:24px;
}

.medicine-modal.show{
    display:flex;
}

.medicine-modal-content{
    position:relative;
    width:100%;
    max-width:900px;
    max-height:90vh;
    overflow-y:auto;
    background:#fff;
    border-radius:28px;
    padding:30px;
    box-shadow:0 30px 70px rgba(0,0,0,.22);
    animation:fadeUp .25s ease;
}

.medicine-modal-close{
    position:absolute;
    top:14px;
    right:14px;
    width:42px;
    height:42px;
    border:none;
    border-radius:50%;
    background:#f1f5f9;
    color:#0f172a;
    font-size:24px;
    font-weight:900;
    cursor:pointer;
    transition:.2s ease;
}

.medicine-modal-close:hover{
    background:#e2e8f0;
    transform:rotate(90deg);
}

.medicine-modal-head{
    margin-bottom:20px;
}

.modal-pill{
    display:inline-block;
    padding:7px 12px;
    border-radius:999px;
    background:#dbeafe;
    color:#1d4ed8;
    font-weight:800;
    font-size:13px;
    margin-bottom:12px;
}

.medicine-modal-head h2{
    margin:0;
    font-size:34px;
    line-height:1.2;
    color:#0f172a;
    font-weight:900;
}

.modal-info-grid{
    display:grid;
    grid-template-columns:repeat(3, 1fr);
    gap:14px;
    margin-bottom:20px;
}

.modal-info-card{
    background:#f8fafc;
    border:1px solid #e2e8f0;
    border-radius:18px;
    padding:16px;
}

.info-label{
    display:block;
    font-size:13px;
    color:#64748b;
    margin-bottom:6px;
    font-weight:700;
}

.info-value{
    display:block;
    font-size:18px;
    color:#0f172a;
    font-weight:900;
}

.price-value{
    color:#dc2626;
}

.modal-section{
    background:#fff;
    border:1px solid #eef2f7;
    border-radius:18px;
    padding:18px;
    margin-bottom:16px;
}

.modal-section h4{
    margin:0 0 8px;
    font-size:18px;
    font-weight:900;
    color:#0f172a;
}

.modal-section p{
    margin:0;
    color:#475569;
    line-height:1.75;
    white-space:pre-line;
}

@keyframes fadeUp{
    from{
        opacity:0;
        transform:translateY(12px) scale(.98);
    }
    to{
        opacity:1;
        transform:translateY(0) scale(1);
    }
}

@media (max-width: 992px){
    .medicine-header h1{
        font-size:42px;
    }

    .table-wrap{
        overflow:auto;
    }

    .modal-info-grid{
        grid-template-columns:1fr;
    }
}

@media (max-width: 640px){
    .search-form{
        grid-template-columns:1fr;
    }

    .medicine-header h1{
        font-size:34px;
    }

    .medicine-modal{
        padding:12px;
    }

    .medicine-modal-content{
        padding:22px 18px;
        border-radius:22px;
    }

    .medicine-modal-head h2{
        font-size:28px;
    }
}
</style>