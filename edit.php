<?php
include('db.php');

$id = $_GET['id'];

$result = $conn->query("SELECT * FROM products WHERE id=$id");
$product = $result->fetch_assoc();
?>

<h2>تعديل المنتج</h2>

<form method="POST" action="update.php">
    <input type="hidden" name="id" value="<?= $product['id'] ?>">

    <input type="text" name="name" value="<?= $product['name'] ?>"><br><br>

    <input type="text" name="price" value="<?= $product['price'] ?>"><br><br>

    <input type="text" name="image" value="<?= $product['image'] ?>"><br><br>

    <button type="submit">حفظ التعديل</button>
</form>