<?php
session_start();
include('db.php');

$name = $_POST['name'];
$address = $_POST['address'];

$total = 0;

// حساب الإجمالي
foreach($_SESSION['cart'] as $id => $qty){
    $result = $conn->query("SELECT * FROM products WHERE id=$id");
    $product = $result->fetch_assoc();

    $price = (int)$product['price'];
    $total += $price * $qty;
}

// حفظ الطلب
$conn->query("INSERT INTO orders (name, address, total)
VALUES ('$name', '$address', '$total')");

// آخر order id
$order_id = $conn->insert_id;

// حفظ المنتجات
foreach($_SESSION['cart'] as $id => $qty){
    $conn->query("INSERT INTO order_items (order_id, product_id, quantity)
    VALUES ($order_id, $id, $qty)");
}

// تفريغ الكارت
unset($_SESSION['cart']);

echo "تم الطلب بنجاح ✅";