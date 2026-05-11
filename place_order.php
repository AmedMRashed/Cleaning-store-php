<?php
session_start();
include('db.php');

if(empty($_SESSION['cart'])){
    die("السلة فاضية");
}

$name = $_POST['name'];
$phone = $_POST['phone'];
$address = $_POST['address'];

$total = 0;

/* 1. نحسب الإجمالي */
foreach($_SESSION['cart'] as $id => $qty){

    $product = $conn->query("SELECT * FROM products WHERE id=$id")->fetch_assoc();

    $total += $product['price'] * $qty;
}

/* 2. نحفظ الطلب الأساسي */
$stmt = $conn->prepare("INSERT INTO orders(name,phone,address,total) VALUES(?,?,?,?)");
$stmt->bind_param("sssi", $name, $phone, $address, $total);
$stmt->execute();

$order_id = $conn->insert_id; // 👈 أهم سطر

/* 3. نحفظ المنتجات داخل الطلب */
foreach($_SESSION['cart'] as $id => $qty){

    $product = $conn->query("SELECT * FROM products WHERE id=$id")->fetch_assoc();

    $stmt = $conn->prepare("
        INSERT INTO order_items(order_id,product_id,price,quantity)
        VALUES(?,?,?,?)
    ");

    $stmt->bind_param(
        "iiii",
        $order_id,
        $id,
        $product['price'],
        $qty
    );

    $stmt->execute();
}

/* 4. تفريغ السلة */
unset($_SESSION['cart']);

/* 5. تحويل */
header("Location: success.php");
exit;
?>