<?php
require_once "../middleware/check_admin.php";
require_once "../config/db_connect.php";

$admin_id = $_SESSION['admin_id'];
$admin_name = $_SESSION['user_name'];
$profile_image = $_SESSION['profile_image'] ?? 'default.png';

// นับจำนวนห้อง
$stmt = $pdo->query("SELECT COUNT(*) FROM rooms");
$total_rooms = $stmt->fetchColumn();

// นับจำนวนผู้ใช้
$stmt = $pdo->query("SELECT COUNT(*) FROM users");
$total_users = $stmt->fetchColumn();
?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard</title>

<style>
body {
    font-family: Arial;
    background: #f4f6f9;
    margin: 0;
    padding: 20px;
}

.card {
    background: white;
    padding: 20px;
    border-radius: 10px;
    max-width: 600px;
    margin: auto;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

.admin-box {
    display: flex;
    align-items: center;
    margin-bottom: 20px;
    padding: 10px;
    background: #eef2ff;
    border-radius: 8px;
}

.admin-box img {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    object-fit: cover;
    margin-right: 15px;
    border: 3px solid #4e73df;
}

.admin-info {
    font-size: 14px;
}

h2 {
    margin-top: 0;
}

ul {
    padding-left: 18px;
}

a {
    text-decoration: none;
    margin-right: 10px;
}

.btn {
    padding: 6px 12px;
    background: #4e73df;
    color: white;
    border-radius: 5px;
}

.logout {
    background: #e74a3b;
}
</style>
</head>
<body>

<div class="card">

    <!-- กล่องข้อมูลแอดมิน -->
    <div class="admin-box">
        <img src="../uploads/admins/<?= htmlspecialchars($profile_image) ?>" alt="Admin">
        <div class="admin-info">
            <strong><?= htmlspecialchars($admin_name) ?></strong><br>
            รหัสแอดมิน: <?= htmlspecialchars($admin_id) ?>
        </div>
    </div>

    <h2>📊 สรุปข้อมูลระบบ</h2>

    <ul>
        <li>จำนวนห้องทั้งหมด: <strong><?= $total_rooms ?></strong></li>
        <li>จำนวนผู้ใช้ทั้งหมด: <strong><?= $total_users ?></strong></li>
    </ul>

    <br>

    <a href="manage_rooms.php" class="btn">จัดการห้อง</a>
    <a href="../auth/logout.php" class="btn logout">Logout</a>

</div>

</body>
</html>