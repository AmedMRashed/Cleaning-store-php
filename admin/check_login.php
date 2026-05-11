<?php
session_start();
include('../db.php');

if($_SERVER['REQUEST_METHOD'] !== 'POST'){
    header("Location: login.php");
    exit;
}

$username = trim($_POST['username']);
$password = trim($_POST['password']);

$stmt = $conn->prepare("SELECT * FROM users WHERE username=?");
$stmt->bind_param("s", $username);
$stmt->execute();

$result = $stmt->get_result();
$user = $result->fetch_assoc();

if($user && password_verify($password, $user['password'])){

    $_SESSION['admin'] = $user['id'];

    header("Location: index.php");
    exit;

}else{
    header("Location: login.php?error=1");
    exit;
}