<?php
session_start();

// เช็คว่าเป็น admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

require_once "../config/db_connect.php";

// เช็คค่าที่ส่งมา
if (!isset($_GET['id']) || !isset($_GET['status'])) {
    header("Location: bookings.php");
    exit();
}

$id = $_GET['id'];
$status = $_GET['status'];

// อนุญาตเฉพาะ approved หรือ rejected เท่านั้น
if (!in_array($status, ['approved', 'rejected'])) {
    header("Location: bookings.php");
    exit();
}

// อัปเดตสถานะ
$stmt = $pdo->prepare("UPDATE bookings SET status = ? WHERE id = ?");
$stmt->execute([$status, $id]);

// กลับไปหน้า bookings
header("Location: bookings.php");
exit();