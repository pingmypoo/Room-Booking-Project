<?php
session_start();
require_once "../config/db_connect.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'user') {
    header("Location: ../auth/login.php");
    exit();
}

$name = $_SESSION['user_name'];

/* ดึงรูปทั้งหมด */
$stmt = $pdo->query("
    SELECT image_path 
    FROM room_images
    ORDER BY id ASC
");

$images = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>User Dashboard</title>

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family: "Segoe UI", sans-serif;
}

body{
height:100vh;
background:linear-gradient(135deg,#4facfe,#8e44ad);
overflow:hidden;
}

/* HEADER */

.header{
position:absolute;
top:0;
left:0;
width:100%;
display:flex;
justify-content:space-between;
align-items:center;
padding:20px 40px;
color:white;
z-index:10;
}

.header h2{
font-size:22px;
}

/* SLIDER */

.slider{
position:relative;
width:100%;
height:100vh;
overflow:hidden;
}

.slide{
position:absolute;
width:100%;
height:100%;
opacity:0;
transition:opacity 1s ease-in-out;
}

.slide img{
width:100%;
height:100%;
object-fit:cover;
}

/* ACTIVE */

.slide.active{
opacity:1;
}

/* OVERLAY */

.overlay{
position:absolute;
top:0;
left:0;
width:100%;
height:100%;
background:rgba(0,0,0,0.35);
display:flex;
justify-content:center;
align-items:center;
flex-direction:column;
color:white;
text-align:center;
padding:20px;
}

/* CARD */

.card{
background:rgba(255,255,255,0.15);
backdrop-filter:blur(10px);
padding:35px 40px;
border-radius:15px;
box-shadow:0 10px 30px rgba(0,0,0,0.3);
}

.card h1{
margin-bottom:10px;
}

.card p{
margin-bottom:20px;
}

/* BUTTON */

.btn{
display:inline-block;
padding:12px 25px;
border-radius:8px;
text-decoration:none;
font-weight:bold;
margin:5px;
}

.btn-book{
background:#4facfe;
color:white;
}

.btn-book:hover{
background:#2f80ed;
}

.btn-logout{
background:#ff4b5c;
color:white;
}

.btn-logout:hover{
background:#d63031;
}

</style>
</head>

<body>

<div class="header">
<h2>Room Booking System</h2>
<div>👤 <?= htmlspecialchars($name) ?></div>
</div>

<div class="slider">

<?php foreach($images as $key => $img): ?>

<div class="slide <?= $key == 0 ? 'active' : '' ?>">
<img src="../uploads/rooms/<?= htmlspecialchars($img['image_path']) ?>">
</div>

<?php endforeach; ?>


<div class="overlay">

<div class="card">

<h1>ยินดีต้อนรับ <?= htmlspecialchars($name) ?> 👋</h1>

<p>ระบบจองห้องประชุมออนไลน์</p>

<a href="../booking/index.php" class="btn btn-book">
จองห้องประชุม
</a>

<a href="../auth/logout.php" class="btn btn-logout">
ออกจากระบบ
</a>

</div>

</div>

</div>


<script>

let slides = document.querySelectorAll(".slide");
let index = 0;

function showSlide(){

slides.forEach(slide => slide.classList.remove("active"));

index++;

if(index >= slides.length){
index = 0;
}

slides[index].classList.add("active");

}

setInterval(showSlide,3000);

</script>

</body>
</html>