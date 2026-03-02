<?php
require_once "../middleware/check_admin.php";
require_once "../config/db_connect.php";

// จำนวนห้องทั้งหมด
$stmt = $pdo->query("SELECT COUNT(*) FROM rooms");
$total_rooms = $stmt->fetchColumn();

// จำนวนผู้ใช้ทั้งหมด
$stmt = $pdo->query("SELECT COUNT(*) FROM users_id");
$total_users = $stmt->fetchColumn();
?>

<h1>Admin Dashboard</h1>
<p>Welcome <?= htmlspecialchars($_SESSION['user_name']); ?></p>

<hr>

<h2>สรุปข้อมูลระบบ</h2>

<ul>
    <li>จำนวนห้องทั้งหมด: <strong><?= $total_rooms ?></strong></li>
    <li>จำนวนผู้ใช้ทั้งหมด: <strong><?= $total_users ?></strong></li>
</ul>

<br>
<a href="../rooms/index.php">จัดการห้อง</a> |
<a href="../auth/logout.php">Logout</a>