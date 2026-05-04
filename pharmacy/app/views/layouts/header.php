<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Quản lý nhà thuốc</title>

<style>

body{
    margin:0;
    font-family: "Segoe UI", Arial, sans-serif;
    background:#f4f6f9;
}

/* TOP HEADER */

.topbar{
    background:linear-gradient(90deg,#2ecc71,#27ae60);
    color:white;
    padding:12px 30px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    box-shadow:0 2px 6px rgba(0,0,0,0.15);
}

/* LOGO */

.logo{
    font-size:22px;
    font-weight:bold;
    letter-spacing:1px;
}

/* USER */

.user{
    font-size:15px;
}

/* MENU */

.navbar{
    background:#27ae60;
    padding:12px 30px;
    display:flex;
    gap:20px;
    align-items:center;
}

/* MENU LINK */

.navbar a{
    color:white;
    text-decoration:none;
    padding:8px 14px;
    border-radius:6px;
    font-weight:500;
    transition:0.25s;
}

/* HOVER */

.navbar a:hover{
    background:#2ecc71;
    transform:translateY(-1px);
}

/* ACTIVE */

.navbar a.active{
    background:#1e8449;
}

/* RESPONSIVE */

@media(max-width:768px){

.navbar{
flex-wrap:wrap;
}

}

</style>
</head>

<body>

<div class="topbar">

<div class="logo">
🏥 Pharmacy Manager
</div>

<div class="user">
Xin chào <b>Admin</b>
</div>

</div>

<div class="navbar">

<a class="active" href="/pharmacy/public/admin">
📊 Dashboard
</a>

<a href="/pharmacy/public/medicine">
💊 Quản lý thuốc
</a>

<a href="/pharmacy/public/stock">
📦 Tồn kho
</a>

<a href="/pharmacy/public/import">
⬇️ Nhập thuốc
</a>

<a href="/pharmacy/public/export">
⬆️ Xuất thuốc
</a>

<a href="/pharmacy/public/logout">
🚪 Đăng xuất
</a>

</div>