<?php
include('../db.php');

$result = $conn->query("SELECT COUNT(*) as c FROM orders WHERE is_read = 0");
$row = $result->fetch_assoc();

echo json_encode([
    "count" => $row['c']
]);
?>