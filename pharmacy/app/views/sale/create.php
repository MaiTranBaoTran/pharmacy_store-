<?php
$medicines = $medicines ?? [];
$stockMap = $stockMap ?? [];

$queryBase = [
    'keyword' => $_GET['keyword'] ?? '',
    'price_range' => $_GET['price_range'] ?? '',
    'min_price' => $_GET['min_price'] ?? '',
    'max_price' => $_GET['max_price'] ?? '',
];

$currentSort = $_GET['sort'] ?? 'default';
$cartCount = $cartCount ?? count($_SESSION['cart'] ?? []);
?>

<h2 class="sale-title">Bán thuốc</h2>

<?php if (!empty($error)): ?>
    <div class="alert-box error-box"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<?php if (!empty($success)): ?>
    <div class="alert-box success-box"><?= htmlspecialchars($success) ?></div>
<?php endif; ?>

<div class="sale-page">
    <aside class="sale-sidebar">
        <div class="filter-box">
            <div class="filter-header">
                <h3>Bộ lọc</h3>
                <a href="/pharmacy/public/sale/create">Thiết lập lại</a>
            </div>

            <form method="GET" action="/pharmacy/public/sale/create">
                <div class="filter-group">
                    <label>Tìm kiếm thuốc</label>
                    <input
                        type="text"
                        name="keyword"
                        placeholder="Nhập tên thuốc..."
                        value="<?= htmlspecialchars($_GET['keyword'] ?? '') ?>"
                    >
                </div>

                <div class="filter-group">
                    <label>Khoảng giá</label>

                    <label class="radio-item">
                        <input type="radio" name="price_range" value="under_100" <?= (($_GET['price_range'] ?? '') === 'under_100') ? 'checked' : '' ?>>
                        <span>Dưới 100.000 đ</span>
                    </label>

                    <label class="radio-item">
                        <input type="radio" name="price_range" value="100_300" <?= (($_GET['price_range'] ?? '') === '100_300') ? 'checked' : '' ?>>
                        <span>100.000 đ - 300.000 đ</span>
                    </label>

                    <label class="radio-item">
                        <input type="radio" name="price_range" value="300_500" <?= (($_GET['price_range'] ?? '') === '300_500') ? 'checked' : '' ?>>
                        <span>300.000 đ - 500.000 đ</span>
                    </label>

                    <label class="radio-item">
                        <input type="radio" name="price_range" value="over_500" <?= (($_GET['price_range'] ?? '') === 'over_500') ? 'checked' : '' ?>>
                        <span>Trên 500.000 đ</span>
                    </label>
                </div>

                <div class="filter-group">
                    <label>Khoảng giá tùy chọn</label>
                    <div class="price-row">
                        <input
                            type="number"
                            name="min_price"
                            placeholder="Tối thiểu"
                            value="<?= htmlspecialchars($_GET['min_price'] ?? '') ?>"
                        >
                        <input
                            type="number"
                            name="max_price"
                            placeholder="Tối đa"
                            value="<?= htmlspecialchars($_GET['max_price'] ?? '') ?>"
                        >
                    </div>
                </div>

                <button type="submit" class="btn-apply">Áp dụng</button>
            </form>
        </div>
    </aside>

    <section class="sale-content">
        <div class="sale-topbar">
            <h3>Sắp xếp theo:</h3>

            <div class="topbar-actions">
                <div class="sort-buttons">
                    <a class="sort-btn <?= $currentSort === 'default' ? 'active' : '' ?>" href="/pharmacy/public/sale/create?<?= http_build_query(array_merge($queryBase, ['sort' => 'default'])) ?>">
                        Đề xuất
                    </a>
                    <a class="sort-btn <?= $currentSort === 'price_desc' ? 'active' : '' ?>" href="/pharmacy/public/sale/create?<?= http_build_query(array_merge($queryBase, ['sort' => 'price_desc'])) ?>">
                        Giá giảm dần
                    </a>
                    <a class="sort-btn <?= $currentSort === 'price_asc' ? 'active' : '' ?>" href="/pharmacy/public/sale/create?<?= http_build_query(array_merge($queryBase, ['sort' => 'price_asc'])) ?>">
                        Giá tăng dần
                    </a>
                </div>

                <a href="/pharmacy/public/cart/index" class="cart-link top-cart-link">
                    Giỏ hàng / Thanh toán
                    <span class="cart-count"><?= (int)$cartCount ?></span>
                </a>
            </div>
        </div>

        <div class="medicine-grid">
            <?php if (!empty($medicines)): ?>
                <?php foreach ($medicines as $m): ?>
                    <?php
                        $stock = (int)($stockMap[$m['id']] ?? 0);
                        $price = isset($m['price']) ? (float)$m['price'] : 0;
                        $unit = $m['unit'] ?? 'Hộp';

                        $description = $m['description'] ?? 'Chưa có mô tả cho thuốc này.';
                        $uses = $m['uses'] ?? 'Chưa có thông tin công dụng.';
                        $dosage = $m['dosage'] ?? 'Chưa có hướng dẫn sử dụng.';
                        $note = $m['note'] ?? 'Chưa có lưu ý thêm.';

                        $imageMap = [
                            'Paracetamol' => 'PARACETAMOL-31.7.png',
                            'Vitamin C' => 'Vitamin C.jpg',
                            'Aspirin' => 'Aspirin.jpg',
                            'Amoxicillin 500mg' => 'Amoxicillin 500mg.jpg',
                            'Panadol Extra' => 'Panadol Extra.jpg',
                            'Efferalgan 500mg' => 'Efferalgan 500mg.jpg',
                            'Hapacol 650' => 'Hapacol 650.jpg',
                            'Tiffy' => 'Tiffy.jpg',
                            'Decolgen' => 'Decolgen.jpg',
                            'Strepsils' => 'Strepsils.jpg',
                            'Salonpas' => 'Salonpas.jpg',
                            'Voltaren Emulgel' => 'Voltaren Emulgel.jpg',
                            'Smecta' => 'Smecta.jpg',
                            'Berberin' => 'Berberin.jpg',
                            'Oresol' => 'Oresol.jpg',
                            'Enterogermina' => 'Enterogermina.jpg',
                            'Vitamin B1 B6 B12' => 'Vitamin B1 B6 B12.jpg',
                            'Ferrovit' => 'Ferrovit.jpg',
                            'Canxi Corbiere' => 'Canxi Corbiere.jpg',
                            'Omega 3' => 'Omega 3.jpg',
                            'Vitamin D3' => 'Vitamin D3.jpg',
                            'Cetirizine 10mg' => 'Cetirizine 10mg.jpg',
                            'Loratadine 10mg' => 'Loratadine 10mg.jpg',
                        ];

                        $imageFile = $imageMap[$m['name']] ?? 'default-medicine.png';
                        $imagePath = '/pharmacy/public/images/' . rawurlencode($imageFile);

                        $medicineData = [
                            'name' => $m['name'],
                            'image' => $imagePath,
                            'unit' => $unit,
                            'stock' => $stock,
                            'price' => $price > 0 ? number_format($price, 0, ',', '.') . ' đ' : 'Chưa có giá',
                            'description' => $description,
                            'uses' => $uses,
                            'dosage' => $dosage,
                            'note' => $note,
                        ];
                    ?>
                    <div class="medicine-card">
                        <?php if ($stock > 0): ?>
                            <div class="badge-hot">Còn hàng</div>
                        <?php else: ?>
                            <div class="badge-hot badge-out">Hết hàng</div>
                        <?php endif; ?>

                        <div class="medicine-image">
                            <img src="<?= htmlspecialchars($imagePath) ?>" alt="<?= htmlspecialchars($m['name']) ?>">
                        </div>

                        <div class="medicine-body">
                            <h4><?= htmlspecialchars($m['name']) ?></h4>

                            <p class="unit"><?= htmlspecialchars($unit) ?></p>
                            <p class="stock">Tồn kho: <?= $stock ?></p>

                            <?php if ($price > 0): ?>
                                <p class="price"><?= number_format($price, 0, ',', '.') ?> đ</p>
                            <?php else: ?>
                                <p class="price no-price">Chưa có giá</p>
                            <?php endif; ?>

                            <?php if ($stock > 0): ?>
                                <form method="POST" action="/pharmacy/public/cart/add" class="add-cart-form">
                                    <input type="hidden" name="medicine_id" value="<?= (int)$m['id'] ?>">
                                    <input type="hidden" name="unit_price" value="<?= $price > 0 ? $price : 1 ?>">

                                    <div class="qty-row">
                                        <input
                                            type="number"
                                            name="quantity"
                                            value="1"
                                            min="1"
                                            max="<?= $stock ?>"
                                            required
                                        >
                                    </div>

                                    <div class="action-row">
                                        <button
                                            type="button"
                                            class="btn-detail"
                                            onclick='openMedicineModal(<?= json_encode($medicineData, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>)'
                                        >
                                            Chi tiết
                                        </button>

                                        <button type="submit" class="btn-add-cart">Thêm vào giỏ hàng</button>
                                    </div>
                                </form>
                            <?php else: ?>
                                <div class="action-row">
                                    <button
                                        type="button"
                                        class="btn-detail"
                                        onclick='openMedicineModal(<?= json_encode($medicineData, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>)'
                                    >
                                        Chi tiết
                                    </button>
                                    <button class="btn-out" disabled>Hết hàng</button>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="empty-box">
                    <div class="empty-icon">💊</div>
                    <h4>Không tìm thấy thuốc phù hợp</h4>
                    <p>Hãy thử thay đổi bộ lọc hoặc từ khóa tìm kiếm.</p>
                </div>
            <?php endif; ?>
        </div>

        <div class="cart-link-wrap">
            <a href="/pharmacy/public/cart/index" class="cart-link">
                Xem giỏ hàng / Thanh toán
                <span class="cart-count"><?= (int)$cartCount ?></span>
            </a>
        </div>
    </section>
</div>

<div id="medicineDetailModal" class="medicine-modal">
    <div class="medicine-modal-content">
        <button class="medicine-modal-close" onclick="closeMedicineModal()">&times;</button>

        <div class="medicine-modal-grid">
            <div class="medicine-modal-left">
                <img id="modalImage" src="" alt="Thuốc">
            </div>

            <div class="medicine-modal-right">
                <div class="modal-top">
                    <span class="modal-chip">Thông tin thuốc</span>
                    <h2 id="modalName"></h2>
                </div>

                <div class="modal-meta">
                    <div class="modal-meta-item">
                        <span class="meta-label">Đơn vị</span>
                        <span class="meta-value" id="modalUnit"></span>
                    </div>
                    <div class="modal-meta-item">
                        <span class="meta-label">Giá bán</span>
                        <span class="meta-value price-text" id="modalPrice"></span>
                    </div>
                    <div class="modal-meta-item">
                        <span class="meta-label">Tồn kho</span>
                        <span class="meta-value" id="modalStock"></span>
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
    </div>
</div>

<script>
function openMedicineModal(medicine) {
    document.getElementById('modalName').innerText = medicine.name || '';
    document.getElementById('modalImage').src = medicine.image || '';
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
.sale-title{
    margin:10px 0 22px;
    font-size:42px;
    font-weight:900;
    color:#0f2d57;
    letter-spacing:-0.8px;
}

.alert-box{
    padding:14px 18px;
    border-radius:14px;
    margin-bottom:18px;
    font-weight:700;
    box-shadow:0 8px 18px rgba(15,23,42,0.05);
}

.error-box{
    background:linear-gradient(135deg, #fee2e2, #fecaca);
    color:#b91c1c;
    border:1px solid #fca5a5;
}

.success-box{
    background:linear-gradient(135deg, #dcfce7, #bbf7d0);
    color:#166534;
    border:1px solid #86efac;
}

.sale-page{
    display:grid;
    grid-template-columns:300px 1fr;
    gap:24px;
    align-items:start;
}

.filter-box{
    background:linear-gradient(180deg, #ffffff 0%, #eef6ff 100%);
    border-radius:26px;
    padding:22px;
    box-shadow:0 14px 30px rgba(15,23,42,0.08);
    border:1px solid #e5eefb;
}

.filter-header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:22px;
    gap:10px;
}

.filter-header h3{
    margin:0;
    font-size:32px;
    font-weight:900;
    color:#0f172a;
}

.filter-header a{
    text-decoration:none;
    color:#2563eb;
    font-weight:800;
}

.filter-group{
    margin-bottom:22px;
}

.filter-group > label{
    display:block;
    font-size:18px;
    font-weight:800;
    margin-bottom:12px;
    color:#0f172a;
}

.filter-group input[type="text"],
.filter-group input[type="number"]{
    width:100%;
    padding:14px 15px;
    border:1.5px solid #d9e2f1;
    border-radius:16px;
    font-size:16px;
    background:#fff;
    outline:none;
    transition:.2s ease;
}

.filter-group input[type="text"]:focus,
.filter-group input[type="number"]:focus{
    border-color:#60a5fa;
    box-shadow:0 0 0 4px rgba(96,165,250,.14);
}

.radio-item{
    display:flex !important;
    align-items:center;
    gap:12px;
    padding:16px 14px;
    border:1px solid #e5e7eb;
    border-radius:16px;
    margin-bottom:12px;
    cursor:pointer;
    font-weight:700 !important;
    background:#fff;
    transition:.2s ease;
}

.radio-item:hover{
    border-color:#93c5fd;
    background:#f8fbff;
}

.radio-item input{
    width:18px;
    height:18px;
}

.price-row{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:10px;
}

.btn-apply{
    width:100%;
    background:linear-gradient(135deg, #2563eb, #1d4ed8);
    color:#fff;
    border:none;
    border-radius:18px;
    padding:16px;
    font-size:19px;
    font-weight:800;
    cursor:pointer;
    box-shadow:0 12px 22px rgba(37,99,235,.22);
    transition:.2s ease;
}

.btn-apply:hover{
    transform:translateY(-2px);
}

.sale-topbar{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:22px;
    gap:14px;
    flex-wrap:wrap;
}

.sale-topbar h3{
    margin:0;
    font-size:28px;
    font-weight:900;
    color:#0f172a;
}

.topbar-actions{
    display:flex;
    align-items:center;
    gap:14px;
    flex-wrap:wrap;
    justify-content:flex-end;
}

.sort-buttons{
    display:flex;
    gap:12px;
    flex-wrap:wrap;
}

.sort-btn{
    padding:13px 22px;
    border:1px solid #d1d5db;
    border-radius:999px;
    text-decoration:none;
    color:#222;
    background:#fff;
    font-weight:800;
    transition:.2s ease;
}

.sort-btn:hover{
    transform:translateY(-2px);
    box-shadow:0 8px 18px rgba(15,23,42,.08);
    color:#111827;
}

.sort-btn.active{
    color:#fff;
    background:linear-gradient(135deg, #0ea5e9, #2563eb);
    border-color:transparent;
}

.medicine-grid{
    display:grid;
    grid-template-columns:repeat(auto-fill, minmax(260px, 1fr));
    gap:22px;
}

.medicine-card{
    background:linear-gradient(180deg, #ffffff 0%, #f8fbff 100%);
    border:1px solid #e5eef8;
    border-radius:24px;
    overflow:hidden;
    box-shadow:0 10px 24px rgba(15,23,42,0.08);
    transition:.25s ease;
    position:relative;
}

.medicine-card:hover{
    transform:translateY(-6px);
    box-shadow:0 18px 34px rgba(15,23,42,0.12);
}

.badge-hot{
    position:absolute;
    top:14px;
    left:14px;
    background:linear-gradient(135deg, #22c55e, #16a34a);
    color:#fff;
    font-size:13px;
    font-weight:800;
    padding:7px 11px;
    border-radius:999px;
    z-index:2;
    box-shadow:0 8px 16px rgba(34,197,94,.18);
}

.badge-out{
    background:linear-gradient(135deg, #9ca3af, #6b7280);
    box-shadow:none;
}

.medicine-image{
    height:230px;
    background:linear-gradient(135deg, #dbeafe 0%, #eef6ff 100%);
    display:flex;
    align-items:center;
    justify-content:center;
    position:relative;
    padding:16px;
}

.medicine-image::after{
    content:"";
    position:absolute;
    width:120px;
    height:120px;
    border-radius:50%;
    background:rgba(59,130,246,.08);
    top:-28px;
    right:-20px;
}

.medicine-image img{
    max-width:80%;
    max-height:170px;
    object-fit:contain;
    position:relative;
    z-index:1;
    display:block;
}

.medicine-body{
    padding:18px;
}

.medicine-body h4{
    margin:0 0 10px;
    font-size:22px;
    line-height:1.35;
    min-height:58px;
    color:#0f172a;
    font-weight:800;
}

.unit{
    font-size:18px;
    font-weight:800;
    margin:8px 0;
    color:#111827;
}

.stock{
    color:#64748b;
    margin-bottom:8px;
    font-size:17px;
}

.price{
    color:#ef4444;
    font-size:21px;
    font-weight:900;
    margin:8px 0 14px;
}

.no-price{
    color:#d97706;
}

.qty-row{
    margin-bottom:12px;
}

.qty-row input{
    width:100%;
    padding:12px 14px;
    border:1px solid #d1d5db;
    border-radius:12px;
    font-size:16px;
    outline:none;
}

.qty-row input:focus{
    border-color:#60a5fa;
    box-shadow:0 0 0 4px rgba(96,165,250,.14);
}

.action-row{
    display:flex;
    gap:10px;
    margin-top:8px;
}

.btn-detail,
.btn-add-cart,
.btn-out{
    flex:1;
    border:none;
    padding:14px;
    border-radius:999px;
    font-size:16px;
    font-weight:800;
    transition:.2s ease;
}

.btn-detail{
    background:#ffffff;
    color:#2563eb;
    border:2px solid #bfdbfe;
    cursor:pointer;
}

.btn-detail:hover{
    background:#eff6ff;
    transform:translateY(-2px);
}

.btn-add-cart{
    background:linear-gradient(135deg, #facc15, #f97316);
    color:#fff;
    cursor:pointer;
    box-shadow:0 10px 18px rgba(249,115,22,.18);
}

.btn-add-cart:hover{
    transform:translateY(-2px);
}

.btn-out{
    background:#e5e7eb;
    color:#6b7280;
    cursor:not-allowed;
}

.cart-link-wrap{
    margin-top:26px;
}

.cart-link{
    display:inline-flex;
    align-items:center;
    gap:10px;
    background:linear-gradient(135deg, #22c55e, #16a34a);
    color:#fff;
    text-decoration:none;
    padding:14px 20px;
    border-radius:14px;
    font-weight:800;
    box-shadow:0 10px 18px rgba(34,197,94,.18);
    transition:.2s ease;
}

.cart-link:hover{
    color:#fff;
    transform:translateY(-2px);
}

.top-cart-link{
    margin-left:auto;
}

.cart-count{
    display:inline-flex;
    align-items:center;
    justify-content:center;
    min-width:28px;
    height:28px;
    padding:0 8px;
    border-radius:999px;
    background:rgba(255,255,255,.2);
    color:#fff;
    font-size:13px;
    font-weight:900;
    line-height:1;
}

.empty-box{
    grid-column:1 / -1;
    background:#fff;
    border-radius:24px;
    padding:40px 20px;
    text-align:center;
    box-shadow:0 10px 24px rgba(15,23,42,0.08);
}

.empty-icon{
    font-size:52px;
    margin-bottom:10px;
}

.empty-box h4{
    margin:0 0 8px;
    font-size:24px;
    font-weight:900;
    color:#0f172a;
}

.empty-box p{
    margin:0;
    color:#6b7280;
    font-size:16px;
}

/* MODAL CHI TIET */
.medicine-modal{
    position:fixed;
    inset:0;
    background:rgba(15,23,42,0.55);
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
    max-width:980px;
    max-height:90vh;
    overflow:hidden;
    background:#fff;
    border-radius:28px;
    box-shadow:0 30px 80px rgba(0,0,0,0.22);
    animation:modalFadeIn .25s ease;
}

.medicine-modal-grid{
    display:grid;
    grid-template-columns:360px 1fr;
}

.medicine-modal-left{
    background:linear-gradient(180deg, #dbeafe 0%, #eff6ff 100%);
    display:flex;
    align-items:center;
    justify-content:center;
    padding:30px;
}

.medicine-modal-left img{
    width:100%;
    max-width:250px;
    max-height:320px;
    object-fit:contain;
    background:#fff;
    border-radius:20px;
    padding:18px;
    box-shadow:0 14px 28px rgba(15,23,42,0.10);
}

.medicine-modal-right{
    padding:30px;
    overflow-y:auto;
    max-height:90vh;
}

.modal-top{
    margin-bottom:18px;
}

.modal-chip{
    display:inline-block;
    padding:7px 12px;
    border-radius:999px;
    background:#dbeafe;
    color:#1d4ed8;
    font-weight:800;
    font-size:13px;
    margin-bottom:12px;
}

.medicine-modal-right h2{
    margin:0;
    font-size:34px;
    line-height:1.2;
    color:#0f172a;
    font-weight:900;
}

.modal-meta{
    display:grid;
    grid-template-columns:repeat(3, 1fr);
    gap:12px;
    margin-bottom:22px;
}

.modal-meta-item{
    background:#f8fafc;
    border:1px solid #e2e8f0;
    border-radius:16px;
    padding:14px;
}

.meta-label{
    display:block;
    font-size:13px;
    color:#64748b;
    margin-bottom:6px;
    font-weight:700;
}

.meta-value{
    display:block;
    font-size:17px;
    color:#0f172a;
    font-weight:900;
}

.price-text{
    color:#ef4444;
}

.modal-section{
    margin-bottom:18px;
    background:#ffffff;
    border:1px solid #edf2f7;
    border-radius:16px;
    padding:16px 18px;
}

.modal-section h4{
    margin:0 0 8px;
    font-size:18px;
    color:#0f172a;
    font-weight:900;
}

.modal-section p{
    margin:0;
    color:#475569;
    line-height:1.75;
    font-size:15.5px;
    white-space:pre-line;
}

.medicine-modal-close{
    position:absolute;
    top:16px;
    right:16px;
    width:42px;
    height:42px;
    border:none;
    border-radius:50%;
    background:#f1f5f9;
    color:#0f172a;
    font-size:24px;
    font-weight:900;
    cursor:pointer;
    z-index:3;
    transition:.2s ease;
}

.medicine-modal-close:hover{
    background:#e2e8f0;
    transform:rotate(90deg);
}

@keyframes modalFadeIn{
    from{
        opacity:0;
        transform:translateY(16px) scale(.98);
    }
    to{
        opacity:1;
        transform:translateY(0) scale(1);
    }
}

@media (max-width: 992px){
    .sale-page{
        grid-template-columns:1fr;
    }

    .topbar-actions{
        width:100%;
        justify-content:flex-start;
    }

    .top-cart-link{
        margin-left:0;
    }

    .medicine-modal-grid{
        grid-template-columns:1fr;
    }

    .medicine-modal-left{
        padding:22px;
    }

    .medicine-modal-right{
        padding:22px;
    }

    .modal-meta{
        grid-template-columns:1fr;
    }
}

@media (max-width: 640px){
    .sale-title{
        font-size:34px;
    }

    .filter-header h3{
        font-size:28px;
    }

    .sale-topbar h3{
        font-size:24px;
    }

    .medicine-grid{
        grid-template-columns:1fr;
    }

    .sort-buttons{
        width:100%;
    }

    .sort-btn{
        text-align:center;
        flex:1 1 100%;
    }

    .action-row{
        flex-direction:column;
    }

    .medicine-modal{
        padding:12px;
    }

    .medicine-modal-content{
        border-radius:20px;
    }

    .medicine-modal-right h2{
        font-size:28px;
    }
}
</style>