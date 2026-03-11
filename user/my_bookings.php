<?php
session_start();

// เช็คสิทธิ์ user
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'user') {
    header("Location: ../auth/login.php");
    exit();
}

require_once "../config/db_connect.php";

$user_id = $_SESSION['user_id'];

// ดึงเฉพาะรายการของ user คนนี้
$stmt = $pdo->prepare("
    SELECT b.*, r.room_name
    FROM bookings b
    JOIN rooms r ON b.room_id = r.id
    WHERE b.user_id = ?
    ORDER BY b.booking_date DESC
");

$stmt->execute([$user_id]);
$bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>ประวัติการจอง</title>

<style>
    .container{
    width:80%;
    margin:auto;
    margin-top:40px;
    background:white;
    padding:30px;
    border-radius:10px;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
}
body{
margin:0;
font-family:Arial;
background:#f8f9fc;
}

.header{
background:linear-gradient(135deg,#4e73df,#1cc88a);
padding:20px;
color:white;
text-align:center;
font-size:24px;
font-weight:bold;
}
table{
width:100%;
border-collapse:collapse;
margin-top:20px;
}

th, td{
padding:12px;
text-align:center;
border-bottom:1px solid #ddd;
}

th{
background:#4e73df;
color:white;
}

tr:nth-child(even){
background:#f8f9fc;
}

tr:hover{
background:#eef2ff;
}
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

.back-btn{
display:inline-block;
margin-left:15%;
margin-top:20px;
padding:10px 18px;
background:#e74a3b;
color:white;
border-radius:8px;
text-decoration:none;
}
.back-btn:hover{
background:#c0392b;
}
</style>
</head>
<body>
<div class="header">
ระบบจองห้องประชุม
</div>

<div class="container">

<h2>ประวัติการจองของฉัน</h2>

<table border="1" cellpadding="8">
    <tr>
        <th>ห้อง</th>
        <th>วันที่</th>
        <th>เวลา</th>
        <th>สถานะ</th>
    </tr>

    <?php foreach ($bookings as $b): ?>
    <tr>
        <td><?= htmlspecialchars($b['room_name']) ?></td>
        <td><?= $b['booking_date'] ?></td>
        <td><?= $b['start_time'] ?> - <?= $b['end_time'] ?></td>
 <td>
<?php if ($b['status'] == 'approved'): ?>
<span style="color:white;background:green;padding:4px 10px;border-radius:6px;">
อนุมัติแล้ว
</span>

<?php elseif ($b['status'] == 'rejected'): ?>
<span style="color:white;background:red;padding:4px 10px;border-radius:6px;">
ถูกปฏิเสธ
</span>

<?php else: ?>
<span style="color:white;background:orange;padding:4px 10px;border-radius:6px;">
รออนุมัติ
</span>
<?php endif; ?>
</td>
    </tr>
    <?php endforeach; ?>

</table>
</div>
<br>
<a href="../booking/index.php" class="back-btn">← กลับหน้าหลัก</a>

</body>
</html>