<?php
session_start();
include('db.php');

if(empty($_SESSION['cart'])){
    echo "<h3 style='text-align:center'>السلة فاضية</h3>";
    exit;
}

$total = 0;
$items = [];
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>Checkout</title>

<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@200..1000&display=swap" rel="stylesheet">

<style>
body{
    font-family:"Cairo";
    background:#f5f6f8;
    margin:0;
    padding:20px;
}

.container{
    max-width:1000px;
    margin:auto;
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:20px;
}

.box{
    background:white;
    padding:20px;
    border-radius:12px;
    box-shadow:0 2px 10px rgba(0,0,0,0.05);
}

input, textarea, select{
    width:100%;
    padding:10px;
    margin:8px 0;
    border:1px solid #ddd;
    border-radius:8px;
}

button{
    width:100%;
    padding:12px;
    background:#10b981;
    color:white;
    border:none;
    border-radius:10px;
    cursor:pointer;
    font-size:16px;
}

.item{
    border-bottom:1px solid #eee;
    padding:10px 0;
}

.total{
    font-size:20px;
    font-weight:bold;
    margin-top:10px;
}
</style>
</head>

<body>

<h2 style="text-align:center">💳 إتمام الطلب</h2>

<div class="container">

<!-- FORM -->
<div class="box">

<form action="place_order.php" method="POST">

    <h3>بيانات العميل</h3>

    <input type="text" name="name" placeholder="الاسم" required>
    <input type="text" name="phone" placeholder="رقم الموبايل" required>
    <textarea name="address" placeholder="العنوان بالتفصيل" required></textarea>

    <select name="payment">
        <option value="cash">الدفع عند الاستلام</option>
        <option value="vodafone">فودافون كاش</option>
    </select>

    <button type="submit">تأكيد الطلب</button>

</form>

</div>

<!-- SUMMARY -->
<div class="box">

<h3>🛒 ملخص الطلب</h3>

<?php
foreach($_SESSION['cart'] as $id => $qty){

    $id = (int)$id;
    $res = $conn->query("SELECT * FROM products WHERE id=$id");
    $p = $res->fetch_assoc();

    if(!$p) continue;

    $price = $p['price'];
    $sub = $price * $qty;
    $total += $sub;

    $items[] = [
        'id'=>$id,
        'qty'=>$qty,
        'price'=>$price
    ];
?>

<div class="item">
    <?= $p['name'] ?> <br>
    <?= $qty ?> × <?= $price ?> = <?= $sub ?> جنيه
</div>

<?php } ?>

<div class="total">
💰 الإجمالي: <?= $total ?> جنيه
</div>

</div>

</div>

</body>
</html>