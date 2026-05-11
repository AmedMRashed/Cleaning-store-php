<?php
include('db.php');

$id = (int)$_GET['id'];

$result = $conn->query("SELECT * FROM products WHERE id=$id");
$product = $result->fetch_assoc();

if(!$product){
    echo "المنتج غير موجود";
    exit;
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تفاصيل المنتج</title>
    <link rel="stylesheet" href="CSS/style.css">
</head>
<body>

<div class="product-details">

    <div class="product-img">
        <img src="admin/uploads/<?= $product['image'] ?>">
    </div>

    <div class="product-info">

        <h1><?= $product['name'] ?></h1>

        <p class="price"><?= $product['price'] ?> جنيه</p>

        <p class="desc">
            هذا المنتج من أفضل منتجات التنظيف بجودة عالية وآمن للاستخدام المنزلي.
        </p>

        <a href="add.php?id=<?= $product['id'] ?>" class="btn-buy">
            🛒 إضافة إلى السلة
        </a>

    </div>

</div>

</body>
</html>