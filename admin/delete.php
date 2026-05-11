<?php
session_start();
include('../db.php');

// حماية
if(!isset($_SESSION['admin'])){
    header("Location: ../login.php");
    exit;
}

if(isset($_GET['id'])){
    $id = (int)$_GET['id'];

    // هات الصورة عشان تمسحها من السيرفر
    $res = $conn->query("SELECT image FROM products WHERE id=$id");
    $p = $res->fetch_assoc();

    if($p){
        // حذف الصورة
        if(file_exists("uploads/".$p['image'])){
            unlink("uploads/".$p['image']);
        }

        // حذف المنتج
        $conn->query("DELETE FROM products WHERE id=$id");
    }
}

header("Location: products.php");
exit;