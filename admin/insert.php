<?php
include('../db.php');

$name = $_POST['name'];
$price = $_POST['price'];

// تأكد إن فولدر uploads موجود
$uploadDir = "uploads/";

// اسم فريد للصورة
$imageName = time() . "_" . $_FILES['image']['name'];
$tmp = $_FILES['image']['tmp_name'];

// رفع الصورة
move_uploaded_file($tmp, $uploadDir . $imageName);

// حفظ في الداتا
$conn->query("INSERT INTO products (name, price, image)
VALUES ('$name', '$price', '$imageName')");

header("Location: products.php");
exit;