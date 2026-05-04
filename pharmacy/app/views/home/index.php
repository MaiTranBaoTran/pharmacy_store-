<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">
<title>Pharmacy System</title>

<link rel="stylesheet" href="/pharmacy/public/css/style.css">

</head>

<body>

<!-- MENU -->
<div class="navbar">

<h2>Pharmacy System</h2>

<div class="menu">

<a href="/pharmacy/public">Trang chủ</a>
<a href="/pharmacy/public/medicine/index">Thuốc</a>
<a href="/pharmacy/public/auth/login">Đăng nhập</a>
<a href="/pharmacy/public/auth/register">Đăng ký</a>

</div>

</div>


<!-- BANNER SLIDER -->

<div class="slider">

<button class="prev">&#10094;</button>

<div class="slides">

<img src="/pharmacy/public/images/1.jpg" class="slide active">
<img src="/pharmacy/public/images/2.jpg" class="slide">
<img src="/pharmacy/public/images/3.jpg" class="slide">

</div>

<button class="next">&#10095;</button>

</div>


<!-- GIỚI THIỆU -->

<div class="intro">

<h2>Hệ thống quản lý nhà thuốc</h2>

<p>
Quản lý thuốc, tồn kho, bán hàng và hóa đơn dễ dàng.
</p>

</div>


<!-- DANH SÁCH THUỐC -->

<h2 class="title">Thuốc nổi bật</h2>

<div class="medicine-list">

<?php if(!empty($medicines)): ?>

<?php foreach($medicines as $m): ?>

<div class="medicine-card">

<img src="/pharmacy/public/images/medicine.png">

<h3><?= htmlspecialchars($m['name']) ?></h3>

<p><?= number_format($m['price']) ?> VND</p>

</div>

<?php endforeach; ?>

<?php endif; ?>

</div>


<script src="/pharmacy/public/js/slider.js"></script>

</body>
</html>