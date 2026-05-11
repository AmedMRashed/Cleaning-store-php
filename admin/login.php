<?php
session_start();
include('../db.php');

$error = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $username = $_POST['username'];
    $password = md5($_POST['password']);

    $query = $conn->query("
        SELECT * FROM admins 
        WHERE username='$username' AND password='$password'
    ");

    if($query->num_rows > 0){
        $admin = $query->fetch_assoc();

        $_SESSION['admin'] = $admin['id'];

        header("Location: index.php");
        exit;
    } else {
        $error = "❌ اسم المستخدم أو كلمة المرور خطأ";
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>تسجيل الدخول</title>

<style>
body{
    margin:0;
    font-family:Cairo;
    background:#f5f6f8;
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
}

.box{
    background:#fff;
    padding:25px;
    border-radius:12px;
    width:300px;
    box-shadow:0 5px 20px rgba(0,0,0,0.1);
}

input{
    width:100%;
    padding:10px;
    margin:8px 0;
    border:1px solid #ddd;
    border-radius:8px;
}

button{
    width:100%;
    padding:10px;
    background:#f68b1e;
    color:#fff;
    border:none;
    border-radius:8px;
    cursor:pointer;
}

.error{
    color:red;
    font-size:14px;
}
</style>
</head>

<body>

<div class="box">

    <h3>🔐 دخول الأدمن</h3>

    <?php if($error) echo "<p class='error'>$error</p>"; ?>

    <form method="POST">

        <input type="text" name="username" placeholder="اسم المستخدم" required>

        <input type="password" name="password" placeholder="كلمة المرور" required>

        <button>دخول</button>

    </form>

</div>

</body>
</html>