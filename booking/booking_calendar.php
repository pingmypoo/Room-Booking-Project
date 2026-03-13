<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once '../config/db_connect.php';

$sql = "SELECT bookings.booking_date, rooms.room_name
FROM bookings
JOIN rooms ON bookings.room_id = rooms.id
WHERE bookings.status = 'approved'";

$stmt = $pdo->query($sql);
$bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);

$events = [];

foreach ($bookings as $b) {
$events[] = [
"title" => $b['room_name'],
"start" => $b['booking_date']
];
}
?>

<!DOCTYPE html>

<html lang="th">
<head>

<meta charset="UTF-8">
<title>ปฏิทินการจองห้อง</title>

<link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js"></script>

<style>

body{
font-family: Arial;
background:#f4f6fb;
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
margin-bottom:20px;
background:#4e73df;
color:white;
padding:8px 16px;
border-radius:6px;
text-decoration:none;
font-size:14px;
}

.back-btn:hover{
background:#2e59d9;
}

/* title */

h2{
text-align:center;
margin-bottom:20px;
}

/* calendar box */

#calendar{
max-width:900px;
margin:auto;
background:white;
padding:20px;
border-radius:10px;
box-shadow:0 5px 15px rgba(0,0,0,0.1);
}

</style>

</head>

<body>

<div class="container">

<a href="index.php" class="back-btn">← กลับหน้าหลัก</a>

<h2>📅 ปฏิทินการจองห้องทั้งหมด</h2>

<div id="calendar"></div>

</div>

<script>

document.addEventListener('DOMContentLoaded', function() {

var calendarEl = document.getElementById('calendar');

var calendar = new FullCalendar.Calendar(calendarEl, {

initialView: 'dayGridMonth',

events: <?php echo json_encode($events); ?>

});

calendar.render();

});

</script>

</body>
</html>
