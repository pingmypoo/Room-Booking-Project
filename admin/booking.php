<?php
session_start();

// เช็คว่าเป็น admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

require_once "../config/db_connect.php";

// ดึงรายการจองทั้งหมด
$stmt = $pdo->query("
    SELECT b.*, r.room_name, u.username
    FROM bookings b
    JOIN rooms r ON b.room_id = r.id
    JOIN users u ON b.user_id = u.id
    ORDER BY b.booking_date DESC
");

$bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>จัดการการจอง</title>
    <link rel="stylesheet" href="../public/style.css">
</head>
<body>

<h2>รายการจองทั้งหมด</h2>

<table border="1" cellpadding="8">
    <tr>
        <th>ห้อง</th>
        <th>ผู้จอง</th>
        <th>วันที่</th>
        <th>เวลา</th>
        <th>สถานะ</th>
        <th>จัดการ</th>
    </tr>

    <?php foreach ($bookings as $b): ?>
    <tr>
        <td><?= htmlspecialchars($b['room_name']) ?></td>
        <td><?= htmlspecialchars($b['username']) ?></td>
        <td><?= $b['booking_date'] ?></td>
        <td><?= $b['start_time'] ?> - <?= $b['end_time'] ?></td>
        <td><?= $b['status'] ?></td>
        <td>
            <?php if ($b['status'] == 'pending'): ?>
                <a href="update_status.php?id=<?= $b['id'] ?>&status=approved">✅ อนุมัติ</a> |
                <a href="update_status.php?id=<?= $b['id'] ?>&status=rejected">❌ ปฏิเสธ</a>
            <?php else: ?>
                -
            <?php endif; ?>
        </td>
    </tr>
    <?php endforeach; ?>
</table>

</body>
</html>