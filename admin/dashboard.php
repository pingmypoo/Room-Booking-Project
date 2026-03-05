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

// นับจำนวนการจองวันนี้
$stmt = $pdo->query("
    SELECT COUNT(*) 
    FROM bookings 
    WHERE DATE(booking_date) = CURDATE()
");
$total_bookings_today = $stmt->fetchColumn();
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

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body>

<div class="card">

<div class="admin-box">
<div class="admin-info">
<strong><?= htmlspecialchars($admin_name) ?></strong><br>
รหัสแอดมิน: <?= htmlspecialchars($admin_id) ?>
</div>
</div>

<h2>📊 สรุปข้อมูลระบบ</h2>

<ul>
<li>จำนวนห้องทั้งหมด: <strong><?= $total_rooms ?></strong></li>
<li>จำนวนผู้ใช้ทั้งหมด: <strong><?= $total_users ?></strong></li>
<li>จำนวนการจองวันนี้: <strong><?= $total_bookings_today ?></strong></li>
</ul>

<br>

<a href="manage_rooms.php" class="btn">จัดการห้อง</a>
<a href="approve_bookings.php" class="btn">อนุมัติการจอง</a>
<a href="../auth/logout.php" class="btn logout">Logout</a>

<br><br>

<h3>📈 กราฟข้อมูลระบบ</h3>

<canvas id="systemChart" height="120"></canvas>

</div>

<script>
const ctx = document.getElementById('systemChart');

new Chart(ctx, {
type: 'bar',
data: {
labels: ['จำนวนห้อง', 'จำนวนผู้ใช้', 'การจองวันนี้'],
datasets: [{
label: 'ข้อมูลระบบ',
data: [
<?= $total_rooms ?>,
<?= $total_users ?>,
<?= $total_bookings_today ?>
],
backgroundColor: [
'#4e73df',
'#1cc88a',
'#f6c23e'
],
borderRadius: 5
}]
},
options: {
responsive: true,
plugins: {
legend: {
display: false
}
},
scales: {
y: {
beginAtZero: true
}
}
}
});
</script>

</body>
</html>