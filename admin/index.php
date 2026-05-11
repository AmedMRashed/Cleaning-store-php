<?php
// session_start();
include('header.php');
include('../db.php');

// check admin login
if(!isset($_SESSION['admin'])){
    header("Location: ../login.php");
    exit;
}

// stats queries
$products = $conn->query("SELECT COUNT(*) as c FROM products")->fetch_assoc();
$orders   = $conn->query("SELECT COUNT(*) as c FROM orders")->fetch_assoc();
?>

<h1>📊 Dashboard</h1>

<div class="cards">

    <div class="card">
        📦 المنتجات: <?= $products['c'] ?>
    </div>

    <div class="card">
        🧾 الطلبات: <?= $orders['c'] ?>
    </div>

</div>

<?php include('footer.php'); ?>