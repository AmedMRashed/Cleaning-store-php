<?php
session_start();
include('../db.php');

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit;
}

$msg = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $old = md5($_POST['old_password']);
    $new = md5($_POST['new_password']);

    $id = $_SESSION['admin'];

    $check = $conn->query("SELECT * FROM admins WHERE id=$id AND password='$old'");

    if($check->num_rows > 0){

        $conn->query("UPDATE admins SET password='$new' WHERE id=$id");

        $msg = "✅ تم تغيير كلمة المرور بنجاح";

    } else {
        $msg = "❌ كلمة المرور القديمة غير صحيحة";
    }
}
?>

<h2>تغيير كلمة المرور</h2>

<p><?= $msg ?></p>

<form method="POST">

    <input type="password" name="old_password" placeholder="كلمة المرور القديمة" required>
    <br><br>

    <input type="password" name="new_password" placeholder="كلمة المرور الجديدة" required>
    <br><br>

    <button>تغيير</button>

</form>