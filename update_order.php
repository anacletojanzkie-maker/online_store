<?php
include '../config/db.php';

if(!isset($_SESSION['admin'])){
    header("Location: ../auth/admin_login.php");
    exit;
}

$id = $_GET['id'];

$conn->query("
UPDATE orders 
SET status='Completed'
WHERE id='$id'
");

header("Location: orders.php");
?>