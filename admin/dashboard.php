<?php
require_once "../middleware/check_admin.php";
require_once "../config/db_connect.php";

$admin_id = $_SESSION['admin_id'];
$admin_name = $_SESSION['user_name'];

$stmt = $pdo->query("SELECT COUNT(*) FROM rooms");
$total_rooms = $stmt->fetchColumn();

$stmt = $pdo->query("SELECT COUNT(*) FROM users");
$total_users = $stmt->fetchColumn();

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

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>

*{
    box-sizing:border-box;
    font-family: "Segoe UI", Arial;
}

body{
    margin:0;
    background:#f5f9fb;
}

/* container */

.container{
    width:90%;
    max-width:1200px;
    margin:auto;
    padding:40px 0;
}

/* header */

.header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:30px;
}

.title{
    font-size:28px;
    font-weight:bold;
    color:#333;
}

.admin-box{
    background:#eaf6f6;
    padding:12px 18px;
    border-radius:8px;
    font-size:14px;
}

/* cards */

.cards{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
    gap:20px;
    margin-bottom:30px;
}

.card{
    background:white;
    padding:25px;
    border-radius:10px;
    box-shadow:0 5px 15px rgba(0,0,0,0.05);
}

.card h3{
    margin:0;
    font-size:16px;
    color:#777;
}

.card p{
    font-size:32px;
    margin:10px 0 0;
    font-weight:bold;
}

/* buttons */

.actions{
    margin-bottom:30px;
}

.btn{
    padding:10px 18px;
    border-radius:6px;
    text-decoration:none;
    color:white;
    margin-right:10px;
    font-size:14px;
}

.blue{
    background:#3b82f6;
}

.green{
    background:#10b981;
}

.red{
    background:#ef4444;
}

/* chart */

.chart-box{
    background:white;
    padding:25px;
    border-radius:10px;
    box-shadow:0 5px 15px rgba(0,0,0,0.05);
}

</style>
</head>

<body>

<div class="container">

<div class="header">
<div class="title">📊 Admin Dashboard</div>

<div class="admin-box">
<strong><?= htmlspecialchars($admin_name) ?></strong><br>
รหัสแอดมิน: <?= htmlspecialchars($admin_id) ?>
</div>
</div>


<!-- cards -->

<div class="cards">

<div class="card">
<h3>จำนวนห้อง</h3>
<p><?= $total_rooms ?></p>
</div>

<div class="card">
<h3>จำนวนผู้ใช้</h3>
<p><?= $total_users ?></p>
</div>

<div class="card">
<h3>การจองวันนี้</h3>
<p><?= $total_bookings_today ?></p>
</div>

</div>


<!-- actions -->

<div class="actions">
<a href="manage_rooms.php" class="btn blue">จัดการห้อง</a>
<a href="approve_bookings.php" class="btn green">อนุมัติการจอง</a>
<a href="../auth/logout.php" class="btn red">Logout</a>
</div>


<!-- chart -->

<div class="chart-box">

<h3>กราฟข้อมูลระบบ</h3>

<canvas id="systemChart"></canvas>

</div>

</div>


<script>

const ctx = document.getElementById('systemChart');

new Chart(ctx, {
type: 'bar',
data: {
labels: ['ห้อง', 'ผู้ใช้', 'การจองวันนี้'],
datasets: [{
label: 'ข้อมูลระบบ',
data: [
<?= $total_rooms ?>,
<?= $total_users ?>,
<?= $total_bookings_today ?>
],
backgroundColor: [
'#3b82f6',
'#10b981',
'#60a5fa'
],
borderRadius:8
}]
},
options:{
responsive:true,
plugins:{
legend:{
display:false
}
},
scales:{
y:{
beginAtZero:true
}
}
}
});

</script>

</body>
</html>