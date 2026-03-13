<?php
session_start();
require_once '../config/db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$sql = "SELECT bookings.booking_date, rooms.room_name, bookings.status
FROM bookings
JOIN rooms ON bookings.room_id = rooms.id
WHERE bookings.user_id = ?
ORDER BY bookings.booking_date DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute([$user_id]);
$history = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>

<html lang="th">
<head>
<meta charset="UTF-8">
<title>ประวัติการจองห้อง</title>

<style>

body{
font-family:'Segoe UI',Arial;
background:linear-gradient(135deg,#eef2f7,#cfd9e8);
padding:40px;
}

/* container */

.container{
max-width:1000px;
margin:auto;
}

/* back button */

.back-btn{
display:inline-block;
margin-bottom:25px;
background:#4e73df;
color:white;
padding:10px 18px;
border-radius:8px;
text-decoration:none;
font-size:14px;
font-weight:500;
transition:0.2s;
}

.back-btn:hover{
background:#2e59d9;
transform:translateY(-1px);
}

/* title */

h2{
text-align:center;
margin-bottom:30px;
font-size:26px;
}

/* card */

.card{
background:white;
padding:25px;
border-radius:14px;
box-shadow:0 8px 25px rgba(0,0,0,0.1);
}

/* table */

table{
width:100%;
border-collapse:collapse;
}

th{
background:linear-gradient(90deg,#36b9cc,#4e73df);
color:white;
padding:14px;
font-size:15px;
}

th:first-child{
border-top-left-radius:10px;
}

th:last-child{
border-top-right-radius:10px;
}

td{
padding:14px;
text-align:center;
border-bottom:1px solid #eee;
}

tr:hover{
background:#f4f8ff;
transition:0.2s;
}

/* number */

.number{
color:#777;
font-weight:600;
}

/* status badge */

.status{
padding:6px 16px;
border-radius:30px;
font-size:13px;
font-weight:600;
display:inline-flex;
align-items:center;
gap:6px;
}

/* dot */

.status::before{
content:"";
width:10px;
height:10px;
border-radius:50%;
}

/* approved */

.approved{
background:#e7f6ec;
color:#1e7e34;
}

.approved::before{
background:#28a745;
}

/* pending */

.pending{
background:#fff4d6;
color:#b78103;
}

.pending::before{
background:#ffc107;
}

/* cancel */

.cancel{
background:#fdeaea;
color:#b02a37;
}

.cancel::before{
background:#dc3545;
}

</style>

</head>

<body>

<div class="container">

<a href="index.php" class="back-btn">← กลับหน้าหลัก</a>

<h2>📋 ประวัติการจองห้อง</h2>

<div class="card">

<table>

<tr>
<th>#</th>
<th>วันที่จอง</th>
<th>ห้อง</th>
<th>สถานะ</th>
</tr>

<?php
$i=1;
foreach($history as $h){

$status = $h['status'] ?? '';

$text = "ไม่ทราบสถานะ";
$class = "pending";

if($status == "approved"){
$text = "อนุมัติแล้ว";
$class = "approved";
}
elseif($status == "pending"){
$text = "รออนุมัติ";
$class = "pending";
}
elseif($status == "rejected"){
$text = "ปฏิเสธ";
$class = "cancel";
}

?>
<tr>
<td><?php echo $i++; ?></td>
<td><?php echo $h['booking_date']; ?></td>
<td><?php echo $h['room_name']; ?></td>
<td>
<span class="status <?php echo $class; ?>">
<?php echo $text; ?>
</span>
</td>
</tr>
<?php } ?>