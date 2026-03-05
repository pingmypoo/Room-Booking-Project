<?php
require_once "../middleware/check_admin.php";
require_once "../config/db_connect.php";

/* อนุมัติ / ปฏิเสธ */
if(isset($_GET['approve'])){
    
    $stmt = $pdo->prepare("
        UPDATE bookings 
        SET status='approved', approved_by=? 
        WHERE id=?
    ");

    $stmt->execute([$_SESSION['admin_id'], $_GET['approve']]);

    header("Location: approve_bookings.php");
    exit;
}

if(isset($_GET['reject'])){

    $stmt = $pdo->prepare("
        UPDATE bookings 
        SET status='rejected', approved_by=? 
        WHERE id=?
    ");

    $stmt->execute([$_SESSION['admin_id'], $_GET['reject']]);

    header("Location: approve_bookings.php");
    exit;
}


/* ดึงข้อมูลการจอง */

$stmt = $pdo->query("
SELECT b.*, r.room_name, u.name AS user_name
FROM bookings b
JOIN rooms r ON b.room_id = r.id
JOIN users_id u ON b.user_id = u.id
ORDER BY b.booking_date DESC
");

$bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>อนุมัติการจอง</title>

<style>

body{
font-family:Arial;
background:#f4f6f9;
padding:30px;
}

table{
width:100%;
border-collapse:collapse;
background:white;
}

th,td{
padding:10px;
border:1px solid #ddd;
text-align:center;
}

th{
background:#4e73df;
color:white;
}

.btn{
padding:5px 10px;
border-radius:5px;
text-decoration:none;
color:white;
}

.approve{ background:#1cc88a; }
.reject{ background:#e74a3b; }
.back{ background:#858796; }

</style>
</head>

<body>

<h2>📅 อนุมัติการจองห้อง</h2>

<table>

<tr>
<th>ID</th>
<th>ผู้จอง</th>
<th>ห้อง</th>
<th>วันที่</th>
<th>เวลา</th>
<th>วัตถุประสงค์</th>
<th>สถานะ</th>
<th>จัดการ</th>
</tr>

<?php foreach($bookings as $b): ?>

<tr>

<td><?= $b['id'] ?></td>

<td><?= htmlspecialchars($b['user_name']) ?></td>

<td><?= htmlspecialchars($b['room_name']) ?></td>

<td><?= $b['booking_date'] ?></td>

<td><?= $b['start_time'] ?> - <?= $b['end_time'] ?></td>

<td><?= htmlspecialchars($b['purpose']) ?></td>

<td><?= $b['status'] ?></td>

<td>

<?php if($b['status']=="pending"): ?>

<a href="?approve=<?= $b['id'] ?>" class="btn approve">อนุมัติ</a>

<a href="?reject=<?= $b['id'] ?>" class="btn reject">ปฏิเสธ</a>

<?php endif; ?>

</td>

</tr>

<?php endforeach; ?>

</table>

<br>

<a href="dashboard.php" class="btn back">⬅ กลับ Dashboard</a>

</body>
</html>