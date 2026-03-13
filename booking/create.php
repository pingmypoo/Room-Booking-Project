<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'user') {
    header("Location: ../auth/login.php");
    exit();
}

require_once "../config/db_connect.php";

if (!isset($_GET['room_id'])) {
    header("Location: index.php");
    exit();
}

$room_id = $_GET['room_id'];

$stmt = $pdo->prepare("SELECT * FROM rooms WHERE id = ?");
$stmt->execute([$room_id]);
$room = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$room) {
    echo "ไม่พบข้อมูลห้อง";
    exit();
}

/* ดึงรูปห้อง */
$stmt = $pdo->prepare("SELECT * FROM room_images WHERE room_id=?");
$stmt->execute([$room_id]);
$images = $stmt->fetchAll(PDO::FETCH_ASSOC);
/* ดึงวันจองของห้อง */
$stmt = $pdo->prepare("
SELECT booking_date, start_time, end_time, status
FROM bookings
WHERE room_id = ?
AND status IN ('pending','approved')
");

$stmt->execute([$room_id]);
$bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $booking_date = $_POST['booking_date'];
    $start_time = $_POST['start_time'];
    $end_time = $_POST['end_time'];
    $purpose = $_POST['purpose'];
    $user_id = $_SESSION['user_id'];

    if ($booking_date < date("Y-m-d")) {
        $message = "❌ ไม่สามารถจองย้อนหลังได้";
    }

    elseif ($start_time >= $end_time) {
        $message = "❌ เวลาเริ่มต้องน้อยกว่าเวลาสิ้นสุด";
    }

    else {

        $check = $pdo->prepare("
            SELECT COUNT(*) FROM bookings
            WHERE room_id = ?
            AND booking_date = ?
            AND status IN ('pending','approved')
            AND (start_time < ? AND end_time > ?)
        ");

        $check->execute([$room_id, $booking_date, $end_time, $start_time]);
        $isOverlap = $check->fetchColumn();

        if ($isOverlap > 0) {
            $message = "❌ เวลานี้มีการจองแล้ว";
        } else {

            $insert = $pdo->prepare("
                INSERT INTO bookings 
                (room_id, user_id, booking_date, start_time, end_time, purpose, status)
                VALUES (?, ?, ?, ?, ?, ?, 'pending')
            ");

            $insert->execute([
                $room_id,
                $user_id,
                $booking_date,
                $start_time,
                $end_time,
                $purpose
            ]);

            $message = "✅ จองสำเร็จ รอการอนุมัติ";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>จองห้อง</title>
<link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js"></script>
<style>
.container-booking{
    display: flex;
    gap: 40px;
    align-items: flex-start;
    justify-content: center;
}

/* ฝั่งรูป */
.left{
    width: 45%;
}

.gallery{
    display: grid;
    grid-template-columns: repeat(2,1fr);
    gap: 10px;
}

.gallery img{
    width:100%;
    height:220px;
    object-fit: cover;
    border-radius: 10px;
}

/* ฝั่งปฏิทิน */
.right{
    width: 55%;
    
}
#calendar{
    max-width: 500px;
    margin-bottom: 20px;
}
/* ปรับขนาดปฏิทิน */
.fc{
    max-width: 600px;
}
body{
    font-family: Arial;
    background: linear-gradient(135deg,#e6f3ff,#e6fff5);
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
}

/* CARD */

.card{
    width:1000px;
    background:white;
    border-radius:16px;
    display:flex;
    overflow:hidden;
    box-shadow:0 8px 25px rgba(0,0,0,0.08);
}

/* LEFT IMAGE */

.left{
    width:45%;
    background:#f8fbff;
    padding:20px;
    border-right:1px solid #eee;
}

.gallery{
    display:grid;
    grid-template-columns:repeat(2,1fr);
    gap:10px;
}

.gallery img{
    width:100%;
    height:200px;
    object-fit:cover;
    border-radius:10px;
}

/* RIGHT FORM */

.right{
    width:55%;
    display:flex;
    flex-direction:column;
    align-items:center;
}

h2{
    margin-bottom:20px;
    color:#333;
}

.form-group{
    margin-bottom:18px;
}

label{
    display:block;
    margin-bottom:6px;
    font-weight:500;
}

input, textarea{
    width:100%;
    padding:10px;
    border-radius:8px;
    border:1px solid #ddd;
    font-size:14px;
}

/* TIME ROW */

.row{
    display:flex;
    gap:20px;
}

.row .form-group{
    flex:1;
}

/* BUTTON */

.btn{
    margin-top:10px;
    background:#4e73df;
    color:white;
    border:none;
    padding:12px 20px;
    border-radius:8px;
    cursor:pointer;
    font-size:15px;
}

.btn:hover{
    background:#2e59d9;
}

.back{
    display:block;
    margin-top:15px;
    color:#666;
    text-decoration:none;
}

.message{
    margin-bottom:15px;
    font-weight:bold;
}
#calendar{
margin-top:20px;
background:white;
padding:15px;
border-radius:10px;
box-shadow:0 2px 10px rgba(0,0,0,0.1);
}
</style>
</head>

<body>

<div class="card">

<!-- LEFT : ROOM IMAGES -->

<div class="left">

<h3>ภาพห้อง</h3>

<div class="gallery">

<?php if($images): ?>
<?php foreach($images as $img): ?>

<img src="../uploads/rooms/<?php echo $img['image_path']; ?>">

<?php endforeach; ?>

<?php else: ?>

<img src="../uploads/rooms/default.jpg">

<?php endif; ?>

</div>

</div>

<!-- RIGHT : FORM -->

<div class="right">

<h2>จองห้อง: <?= htmlspecialchars($room['room_name']) ?></h2>

<?php if($message): ?>
<div class="message"><?= $message ?></div>
<?php endif; ?>

<form method="POST">
<h3 style="margin-top:20px;">ปฏิทินการจอง</h3>
<div id="calendar"></div>

<div style="margin-top:10px;font-size:14px;">
<span style="color:green;">● อนุมัติแล้ว</span>
&nbsp;&nbsp;
<span style="color:orange;">● รออนุมัติ</span>
</div>

<div class="form-group">
<label>วันที่</label>
<input type="date" name="booking_date" required>
</div>

<div class="row">

<div class="form-group">
<label>เวลาเริ่ม</label>
<input type="time" name="start_time" required>
</div>

<div class="form-group">
<label>เวลาสิ้นสุด</label>
<input type="time" name="end_time" required>
</div>

</div>

<div class="form-group">
<label>วัตถุประสงค์</label>
<textarea name="purpose" rows="3" required></textarea>
</div>

<button type="submit" class="btn">ยืนยันการจอง</button>

</form>

<a class="back" href="room_detail.php?id=<?= $room['id'] ?>">← กลับ</a>

</div>

</div>

<script>

document.addEventListener('DOMContentLoaded', function() {

var calendarEl = document.getElementById('calendar');

var calendar = new FullCalendar.Calendar(calendarEl, {

    initialView: 'dayGridMonth',

events: [
<?php foreach($bookings as $index => $b){ ?>
{
title: '<?= $b['status']=="approved" ? "อนุมัติแล้ว" : "รออนุมัติ" ?> <?= $b['start_time'] ?> - <?= $b['end_time'] ?>',
start: '<?= $b['booking_date'] ?>',
color: '<?= $b['status']=="approved" ? "green" : "orange" ?>'
}
<?php if($index < count($bookings)-1) echo ","; ?>
<?php } ?>
]
});

calendar.render();

});

</script>
</body>
</html>