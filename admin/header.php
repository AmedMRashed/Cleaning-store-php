<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: ../login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Panel</title>
    <link rel="stylesheet" href="Css/admin.css">
</head>
<body>

<div class="sidebar">
    <h2>لوحة التحكم</h2>
<a href="profile.php">🔐 تغيير كلمة المرور</a>
    <a href="index.php">📊 الرئيسية</a>
    <a href="products.php">📦 المنتجات</a>
    <a href="add.php">➕ إضافة منتج</a>
    <a href="orders.php">🧾 الطلبات</a>
    <a href="logout.php">🚪 خروج</a>
</div>

<div class="content">