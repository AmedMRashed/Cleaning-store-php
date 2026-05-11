<?php
include('../db.php');

/* 🔔 إشعارات الطلبات الجديدة */
$conn->query("UPDATE orders SET is_read = 1 WHERE is_read = 0");

$newOrders = $conn->query("SELECT COUNT(*) as c FROM orders WHERE is_read = 0");
$newCount = $newOrders->fetch_assoc()['c'];

/* 🔍 بحث */
$search = isset($_GET['search']) ? $_GET['search'] : '';

if($search){
    $orders = $conn->query("
        SELECT * FROM orders 
        WHERE name LIKE '%$search%' 
        ORDER BY id DESC
    ");
} else {
    $orders = $conn->query("SELECT * FROM orders ORDER BY id DESC");
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>لوحة الطلبات</title>

<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@200..1000&display=swap" rel="stylesheet">

<style>

body{
    margin:0;
    font-family:"Cairo",sans-serif;
    background:#f5f6f8;
}

/* HEADER */
.header{
    background:#fff;
    padding:15px 20px;
    border-bottom:1px solid #eee;
    font-size:18px;
    font-weight:bold;
}

/* NOTIFICATION BAR */
.notif{
    background:#fff;
    margin:10px auto;
    padding:12px 15px;
    border-radius:10px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    box-shadow:0 2px 8px rgba(0,0,0,0.05);
}

.notif span:last-child{
    color:#ef4444;
    font-weight:bold;
}

/* CONTAINER */
.container{
    max-width:1000px;
    margin:20px auto;
    padding:0 15px;
}

/* SEARCH */
.search-box{
    margin-bottom:15px;
}

.search-box input{
    padding:8px;
    width:250px;
    border:1px solid #ddd;
    border-radius:8px;
}

.search-box button{
    padding:8px 12px;
    background:#10b981;
    color:#fff;
    border:none;
    border-radius:8px;
}

/* ORDER */
.order{
    background:#fff;
    padding:15px;
    margin-bottom:15px;
    border-radius:12px;
    box-shadow:0 3px 10px rgba(0,0,0,0.05);
    transition:0.2s;
    border-right:4px solid transparent;
}

.order:hover{
    transform:translateY(-3px);
}

/* INFO */
.info{
    display:flex;
    flex-wrap:wrap;
    gap:10px;
    font-size:14px;
    margin-bottom:10px;
}

.info span{
    background:#f3f4f6;
    padding:5px 10px;
    border-radius:8px;
}

/* ITEMS */
.items{
    border-top:1px solid #eee;
    margin-top:10px;
    padding-top:10px;
}

.item{
    display:flex;
    justify-content:space-between;
    font-size:14px;
    padding:4px 0;
}

/* TOTAL */
.total{
    margin-top:10px;
    font-weight:bold;
    color:#f68b1e;
}

/* STATUS BADGE */
.badge{
    display:inline-block;
    padding:4px 10px;
    border-radius:8px;
    font-size:12px;
    color:#fff;
}

.pending{background:#f59e0b;}
.processing{background:#3b82f6;}
.done{background:#10b981;}
.cancelled{background:#ef4444;}

/* FORM */
form{
    margin-top:10px;
}

select{
    padding:6px;
    border-radius:6px;
    border:1px solid #ddd;
}

button{
    padding:6px 10px;
    background:#f68b1e;
    color:#fff;
    border:none;
    border-radius:6px;
    cursor:pointer;
}

</style>
</head>

<body>

<div class="header">🧾 لوحة الطلبات</div>

<div class="container">

<!-- 🔔 Notifications -->
<div class="notif">
    <span>🔔 الإشعارات</span>
    <span><?= $newCount ?> طلب جديد</span>
</div>

<!-- 🔍 Search -->
<form class="search-box" method="GET">
    <input type="text" name="search" placeholder="ابحث باسم العميل">
    <button>بحث</button>
</form>

<?php while($order = $orders->fetch_assoc()){ ?>

<div class="order" style="<?= $order['is_read']==0 ? 'border-right:4px solid #ef4444;' : '' ?>">

    <h3>📦 طلب #<?= $order['id'] ?></h3>

    <div class="info">
        <span>👤 <?= $order['name'] ?></span>
        <span>📞 <?= $order['phone'] ?></span>
        <span>🏠 <?= $order['address'] ?></span>

        <span class="badge <?= $order['status'] ?>">
            <?= $order['status'] ?? 'pending' ?>
        </span>
    </div>

    <div class="items">

        <?php
        $items = $conn->query("
            SELECT oi.*, p.name 
            FROM order_items oi
            JOIN products p ON p.id = oi.product_id
            WHERE oi.order_id = {$order['id']}
        ");

        while($item = $items->fetch_assoc()){
        ?>

        <div class="item">
            <div>🛒 <?= $item['name'] ?></div>
            <div><?= $item['price'] ?> × <?= $item['quantity'] ?></div>
        </div>

        <?php } ?>

    </div>

    <div class="total">
        💰 الإجمالي: <?= $order['total'] ?> جنيه
    </div>

    <form method="POST" action="update_status.php">

        <input type="hidden" name="order_id" value="<?= $order['id'] ?>">

        <select name="status">
            <option value="pending">قيد الانتظار</option>
            <option value="processing">تحت المعالجة</option>
            <option value="done">جاهز</option>
            <option value="cancelled">ملغي</option>
        </select>

        <button>تحديث الحالة</button>

    </form>

</div>

<?php } ?>

</div>
<audio id="notifySound" src="../sounds/notify.mp3" preload="auto"></audio>
<script>

let lastCount = <?= $newCount ?>;

// نخلي المتصفح يسمح بالصوت بعد أول ضغط
document.body.addEventListener("click", () => {
    document.getElementById("notifySound").play().then(a=>{
        document.getElementById("notifySound").pause();
        document.getElementById("notifySound").currentTime = 0;
    }).catch(()=>{});
}, { once: true });

function checkNewOrders(){
    fetch("check_orders.php")
    .then(res => res.json())
    .then(data => {

        if(data.count > lastCount){
            document.getElementById("notifySound").play();
        }

        lastCount = data.count;
    });
}

// كل 5 ثواني يفحص
setInterval(checkNewOrders, 5000);

</script>
</body>
</html>