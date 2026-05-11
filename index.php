<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>المتجر</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@200..1000&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="CSS/style.css">
</head>
<body>

<?php
include('db.php');
?>

<!-- NAVBAR -->
<nav class="navbar">
 <div class="royal-logo">
   متجر أحمد ✨ وليال 
</div>

    <div class="links">
        <a href="index.php">الرئيسية</a>
        <a href="">المنتجات</a>
        <a href="#footer">تواصل معانا</a>
        <a href="cart.php">السلة 🛒</a>
    </div>

    <form method="GET" action="index.php" class="search">
        <input type="text" name="q" placeholder="ابحث عن منتج...">
        <button type="submit">بحث</button>
    </form>
</nav>

<!-- CATEGORY SLIDER -->
<div class="slider-wrapper">
    <div class="slider" id="slider">

        <?php
        $cats = $conn->query("SELECT * FROM categories");
        while($cat = $cats->fetch_assoc()){
        ?>

        <div class="circle">
            <img src="admin/uploads/<?= $cat['image'] ?>" alt="">
            <span><?= $cat['name'] ?></span>
        </div>

        <?php } ?>

    </div>
</div>



<div class="banar">
    <div class="image-banner">
    <img src="images/ChatGPT Image May 12, 2026, 01_19_48 AM.png" alt="">
    </div>
</div>



<?php
if(isset($_GET['q']) && !empty($_GET['q'])){
    $q = $_GET['q'];
    $result = $conn->query("SELECT * FROM products WHERE name LIKE '%$q%'");
} else {
    $result = $conn->query("SELECT * FROM products");
}
?>

<!-- LAYOUT -->
<div class="layout">

    <!-- SIDEBAR -->
    <div class="filters">
        <h3>الأقسام</h3>
        <label><input type="checkbox"> 🧼 منظفات</label>
        <label><input type="checkbox"> 🧴 مطهرات</label>
        <label><input type="checkbox"> 🌸 معطرات</label>
        <label><input type="checkbox"> 🧽 أدوات تنظيف</label>
    </div>

    
    <!-- PRODUCTS -->
    <div class="products" id="products">

    <?php while($row = $result->fetch_assoc()){ ?>

        <div class="product-card">

            <div class="badge">الأكثر مبيعًا</div>

            <img src="admin/uploads/<?= $row['image'] ?>" alt="product">

            <div class="product-info">
                <h3>
    <a href="product.php?id=<?= $row['id'] ?>">
        <?= $row['name'] ?>
    </a>
</h3>

                <div class="rating">
                    ⭐⭐⭐⭐☆ <span>(4.2)</span>
                </div>

                <p class="price"><?= $row['price'] ?> جنيه</p>

                <a href="add_to_cart.php?id=<?= $row['id'] ?>" class="add-btn">
                    🛒 أضف للسلة
                </a>
            </div>

        </div>

    <?php } ?>

    </div>

</div>
<!-- OFFERS SECTION -->
<div class="offers">
    <div class="offer-banner">
        <div class="offer-text">
            <h2>🔥 عروض قوية على المنظفات</h2>
            <p>خصومات تصل إلى 40% على أفضل المنتجات</p>
            <a href="#products">تسوق الآن</a>
        </div>
    </div>
</div>
<!-- WHY US -->
<div class="why-us">

    <h2>لماذا تتسوق من متجرنا؟</h2>

    <div class="why-grid">

        <div class="why-card">
            <span class="icon">🚚</span>
            <h3>توصيل سريع</h3>
            <p>نوصل الطلب خلال 24-48 ساعة</p>
        </div>

        <div class="why-card">
            <span class="icon">💰</span>
            <h3>أفضل الأسعار</h3>
            <p>أسعار منافسة وجودة عالية</p>
        </div>

        <div class="why-card">
            <span class="icon">🧼</span>
            <h3>جودة مضمونة</h3>
            <p>كل المنتجات أصلية 100%</p>
        </div>

    </div>

</div>

<!-- DEALS -->
<div class="deals">

    <h2>🔥 عروض اليوم</h2>

    <div class="deals-grid">

        <div class="deal-card">
            <span>خصم 20%</span>
            <p>منظفات أرضيات</p>
        </div>

        <div class="deal-card">
            <span>خصم 15%</span>
            <p>مطهرات</p>
        </div>

        <div class="deal-card">
            <span>خصم 30%</span>
            <p>معطرات</p>
        </div>

    </div>

</div>

<!-- MOBILE NAV -->
<div class="mobile-nav">

    <a href="index.php">🏠<span>الرئيسية</span></a>

    <a href="#">📦<span>منتجات</span></a>

    <a href="cart.php">🛒<span>السلة</span></a>

    <a href="admin/login.php">🔐<span>حسابي</span></a>

</div>
<!-- FOOTER -->
    <footer class="footer" id="footer">

    <div class="footer-container">

        <!-- LOGO -->
        <div class="footer-box">
            <h2>🛒 Shop</h2>
            <p>
                أفضل متجر للمنظفات والعروض بأسعار ممتازة.
            </p>
        </div>

        <!-- LINKS -->
        <div class="footer-box">
            <h3>روابط سريعة</h3>

            <a href="index.php">الرئيسية</a>
            <a href="#products">المنتجات</a>
            <a href="cart.php">السلة</a>
        </div>

        <!-- CONTACT -->
        <div class="footer-box">
            <h3>تواصل معنا</h3>

            <p>📞 01112163753</p>
            <p>📧 shop@email.com</p>
            <p>📍 الاسماعيلية - التل الكبير البلد</p>
        </div>

    </div>

    <div class="footer-bottom">
        © 2026 جميع الحقوق محفوظة
    </div>

</footer>

<script>

const text = "متجر أحمد وليل";
const typingElement = document.querySelector(".typing");

let index = 0;

function typeText(){

    if(index < text.length){

        typingElement.innerHTML += text.charAt(index);

        index++;

        setTimeout(typeText, 120);
    }

}

typeText();

</script>

<script src="js/script.js"></script>

</body>
</html>
