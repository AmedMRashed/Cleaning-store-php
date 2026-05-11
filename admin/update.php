<?php
session_start();
include('../db.php');

if(!isset($_SESSION['admin'])){
    header("Location: ../login.php");
    exit;
}

$id = (int)$_POST['id'];
$name = $_POST['name'];
$price = $_POST['price'];

// هات الصورة القديمة
$res = $conn->query("SELECT image FROM products WHERE id=$id");
$p = $res->fetch_assoc();

$image = $p['image'];

// لو فيه صورة جديدة
if(!empty($_FILES['image']['name'])){

    $newImage = $_FILES['image']['name'];
    $tmp = $_FILES['image']['tmp_name'];

    move_uploaded_file($tmp, "uploads/".$newImage);

    // حذف القديمة
    if(file_exists("uploads/".$image)){
        unlink("uploads/".$image);
    }

    $image = $newImage;
}

// تحديث
$conn->query("
UPDATE products 
SET name='$name', price='$price', image='$image'
WHERE id=$id
");

header("Location: products.php");
exit;