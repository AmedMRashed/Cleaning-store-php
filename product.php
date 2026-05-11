<?php
include('db.php');

if(!isset($_GET['id']) || empty($_GET['id'])){
    echo "المنتج غير موجود";
    exit;
}

$id = (int) $_GET['id'];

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
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title><?= $product['name'] ?></title>

<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@200..1000&display=swap" rel="stylesheet">

<style>

body{
    margin:0;
    font-family:"Cairo",sans-serif;
    background:#f5f6f8;
}

/* CONTAINER */
.product-page{
    max-width:1100px;
    margin:40px auto;
    background:#fff;
    border-radius:20px;
    padding:30px;
    display:flex;
    gap:40px;
    box-shadow:0 5px 20px rgba(0,0,0,0.08);
}

/* IMAGE */
.product-image{
    flex:1;
}

.product-image img{
    width:100%;
    border-radius:16px;
    background:#fafafa;
    padding:20px;
}

/* INFO */
.product-details{
    flex:1;
}

.product-details h1{
    margin-top:0;
    font-size:30px;
    color:#111827;
}

.rating{
    color:#f59e0b;
    margin:10px 0;
    font-size:18px;
}

.price{
    font-size:32px;
    color:#f68b1e;
    font-weight:bold;
    margin:20px 0;
}

.desc{
    color:#555;
    line-height:1.8;
    margin-bottom:25px;
}

/* BUTTON */
.buy-btn{
    display:inline-block;
    background:#f68b1e;
    color:white;
    text-decoration:none;
    padding:14px 30px;
    border-radius:10px;
    font-size:18px;
    font-weight:bold;
    transition:0.2s;
}

.buy-btn:hover{
    background:#e67e00;
    transform:translateY(-2px);
}

/* BACK */
.back{
    display:inline-block;
    margin-top:20px;
    color:#666;
    text-decoration:none;
}

/* MOBILE */
@media(max-width:768px){

    .product-page{
        flex-direction:column;
        margin:15px;
        padding:20px;
    }

    .product-details h1{
        font-size:24px;
    }

    .price{
        font-size:28px;
    }

}
</style>
</head>
<body>

<div class="product-page">

    <!-- IMAGE -->
    <div class="product-image">
        <img src="admin/uploads/<?= $product['image'] ?>" alt="">
    </div>

    <!-- DETAILS -->
    <div class="product-details">

        <h1><?= $product['name'] ?></h1>

        <div class="rating">
            ⭐⭐⭐⭐☆ (4.5)
        </div>

        <div class="price">
            <?= $product['price'] ?> جنيه
        </div>

        <div class="desc">
            منتج عالي الجودة مناسب للاستخدام اليومي
            ويوفر أفضل أداء بأفضل سعر.
        </div>

        <a href="add_to_cart.php?id=<?= $product['id'] ?>" class="buy-btn">
            🛒 أضف للسلة
        </a>

        <br>

        <a href="index.php" class="back">
            ← الرجوع للمتجر
        </a>

    </div>

</div>

</body>
</html>