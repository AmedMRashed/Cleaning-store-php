<?php
session_start();
include('../db.php');

if(!isset($_SESSION['admin'])){
    header("Location: ../login.php");
    exit;
}

$id = (int)$_GET['id'];
$res = $conn->query("SELECT * FROM products WHERE id=$id");
$product = $res->fetch_assoc();
?>

<form method="POST" action="update.php" enctype="multipart/form-data">

<input type="hidden" name="id" value="<?= $product['id'] ?>">

<input type="text" name="name" value="<?= $product['name'] ?>" required><br><br>

<input type="number" name="price" value="<?= $product['price'] ?>" required><br><br>

<img src="uploads/<?= $product['image'] ?>" width="100"><br><br>

<input type="file" name="image"><br><br>

<button type="submit">💾 حفظ التعديل</button>

</form>