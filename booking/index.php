<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'user') {
    header("Location: ../auth/login.php");
    exit();
}
require_once '../config/db_connect.php';

$stmt = $pdo->prepare("
SELECT r.*, ri.image_path
FROM rooms r
LEFT JOIN room_images ri ON r.id = ri.room_id
WHERE r.status='active'
GROUP BY r.id
");
$stmt->execute();
$rooms = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>จองห้องประชุม</title>

<style>

body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #f8f9fc;
}

/* ===== Table ===== */

table{
width:70%;
margin:40px auto;
border-collapse:collapse;
background:white;
box-shadow:0 4px 10px rgba(0,0,0,0.1);
}

th{
background:#4e73df;
color:white;
padding:12px;
}

td{
padding:10px;
border-bottom:1px solid #ddd;
text-align:center;
}

h2{
text-align:center;
margin-top:30px;
}

/* ===== Header ===== */

.header {
    background: linear-gradient(135deg, #4e73df, #1cc88a);
    padding: 20px;
    color: white;
    text-align: center;
    font-size: 24px;
    font-weight: bold;
}

/* ===== Container ===== */

.container {
    width: 90%;
    margin: 40px auto;
}

/* ===== Room Grid ===== */

.room-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 25px;
}

/* ===== Room Card ===== */

.room-card {
    background: white;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    transition: 0.3s;
}

.room-card:hover {
    transform: translateY(-5px);
}

.room-card img {
    width: 100%;
    height: 200px;
    object-fit: cover;
}

.room-info {
    padding: 20px;
}

.room-info h3 {
    margin: 0 0 10px;
}

.capacity {
    color: #858796;
    margin-bottom: 15px;
}

.btn {
    display: inline-block;
    padding: 10px 18px;
    border-radius: 8px;
    text-decoration: none;
    font-weight: bold;
}

.btn-detail {
    background: #4e73df;
    color: white;
}

.btn-detail:hover {
    background: #2e59d9;
}

.back-btn {
    display: inline-block;
    margin-top: 30px;
    padding: 10px 18px;
    background: #e74a3b;
    color: white;
    border-radius: 8px;
    text-decoration: none;
}

</style>
</head>

<body>

<div class="header">
ระบบจองห้องประชุม
</div>
<div style="margin-bottom:20px;">
    <a href="../user/my_bookings.php" 
       style="background:#36b9cc;
       color:white;
       padding:10px 15px;
       border-radius:8px;
       text-decoration:none;
       font-weight:bold;">
       📋 ประวัติการจอง
    </a>
</div>
<div class="container">

<?php if (count($rooms) > 0): ?>
<div class="room-grid">

<?php foreach ($rooms as $room): ?>
    <div class="room-card">
        
        <!-- ถ้ายังไม่มีรูป ให้ใช้รูป placeholder -->
        <img src="../uploads/rooms/<?= $room['image_path'] ?? 'room.jpg' ?>" alt="room">

        <div class="room-info">
            <h3><?= htmlspecialchars($room['room_name']) ?></h3>
            <div class="capacity">
                ความจุ <?= htmlspecialchars($room['capacity']) ?> คน
            </div>

            <a href="room_detail.php?id=<?= $room['id'] ?>" class="btn btn-detail">
                ดูรายละเอียด
            </a>
        </div>
    </div>
<?php endforeach; ?>

</div>
<?php else: ?>
    <p>ไม่มีห้องว่าง</p>
<?php endif; ?>

<a href="../user/home.php" class="back-btn">กลับหน้าหลัก</a>

</div>

</body>
</html>