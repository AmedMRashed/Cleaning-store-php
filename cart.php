<?php
session_start();
include('db.php');
?>

<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@200..1000&display=swap" rel="stylesheet">

<style>
body{
    font-family:"Cairo";
    background:#f5f6f8;
    margin:0;
    padding:20px;
}

h2{
    text-align:center;
    margin-bottom:20px;
}

.cart-container{
    max-width:800px;
    margin:auto;
}

.cart-item{
    background:white;
    padding:15px;
    margin-bottom:15px;
    border-radius:12px;
    box-shadow:0 2px 10px rgba(0,0,0,0.05);
}

.controls a{
    display:inline-block;
    padding:5px 10px;
    margin:0 5px;
    background:#eee;
    border-radius:6px;
    text-decoration:none;
}

.controls a:hover{
    background:#ddd;
}

.total{
    text-align:center;
    font-size:22px;
    margin-top:20px;
}

.checkout-btn{
    display:block;
    width:100%;
    text-align:center;
    padding:12px;
    background:#10b981;
    color:white;
    text-decoration:none;
    border-radius:10px;
    margin-top:20px;
}
</style>

<h2>🛒 سلة المشتريات</h2>

<div class="cart-container">

<?php
$total = 0;

if(empty($_SESSION['cart'])){
    echo "<p style='text-align:center'>السلة فاضية</p>";
    exit;
}
?>

<?php foreach($_SESSION['cart'] as $id => $qty): ?>

<?php
$id = (int)$id;

$result = $conn->query("SELECT * FROM products WHERE id=$id");
$product = $result->fetch_assoc();

if(!$product) continue;

$price = (int)$product['price'];
$subtotal = $price * $qty;
$total += $subtotal;
?>

<div class="cart-item">

    <h3><?= $product['name'] ?></h3>

    <p>السعر: <?= $price ?> جنيه</p>
    <p>الإجمالي: <?= $subtotal ?> جنيه</p>

    <div class="controls">
        <a href="update.php?id=<?= $id ?>&action=minus">➖</a>
        <strong><?= $qty ?></strong>
        <a href="update.php?id=<?= $id ?>&action=plus">➕</a>
    </div>

    <br>

    <a href="remove.php?id=<?= $id ?>" style="color:red;">حذف</a>

</div>

<?php endforeach; ?>

<div class="total">
💰 الإجمالي: <?= $total ?> جنيه
</div>

<a class="checkout-btn" href="checkout.php">
    إتمام الطلب
</a>

</div>