<?php
require_once '../config/db_connect.php';

$room_id = $_GET['id'] ?? 0;

/* ดึงข้อมูลห้อง */
$stmt = $pdo->prepare("SELECT * FROM rooms WHERE id=?");
$stmt->execute([$room_id]);
$room = $stmt->fetch(PDO::FETCH_ASSOC);

/* ดึงรูปทั้งหมดของห้อง */
$stmt = $pdo->prepare("SELECT * FROM room_images WHERE room_id=?");
$stmt->execute([$room_id]);
$images = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>รายละเอียดห้อง</title>

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family: "Segoe UI", sans-serif;
}

/* BACKGROUND */

body{
background: linear-gradient(135deg,#eef7ff,#e9fff4);
min-height:100vh;
display:flex;
justify-content:center;
align-items:center;
padding:50px;
}

/* CARD */

.card{
background:white;
width:1100px;
max-width:95%;
padding:45px;
border-radius:18px;
box-shadow:0 8px 30px rgba(0,0,0,0.08);
}

/* TITLE */

.room-title{
font-size:32px;
font-weight:600;
margin-bottom:25px;
color:#2c3e50;
}

/* IMAGE GRID */

.image-grid{
display:grid;
grid-template-columns:repeat(3,1fr);
gap:16px;
margin-bottom:30px;
}

.image-grid img{
width:100%;
height:230px;
object-fit:cover;
border-radius:10px;
transition:0.3s;
}

.image-grid img:hover{
transform:scale(1.03);
}

/* ROOM INFO */

.room-info{
font-size:17px;
color:#444;
line-height:1.7;
}

.room-info p{
margin-bottom:8px;
}

/* BUTTON */

.actions{
margin-top:30px;
}

.btn-book{
background:#4aa3ff;
color:white;
padding:12px 28px;
border-radius:8px;
text-decoration:none;
font-size:16px;
font-weight:500;
transition:0.25s;
}

.btn-book:hover{
background:#2f86e6;
}

.btn-back{
margin-left:15px;
text-decoration:none;
color:#666;
font-size:15px;
}

.btn-back:hover{
text-decoration:underline;
}

</style>

</head>
<body>

<div class="card">

<h2 class="room-title"><?php echo $room['room_name']; ?></h2>

<?php if(!empty($images)): ?>

<div class="image-grid">

<?php foreach($images as $img): ?>

<img src="../uploads/rooms/<?php echo $img['image_path']; ?>">

<?php endforeach; ?>

</div>

<?php endif; ?>

<div class="room-info">

<p><strong>👥 ความจุ:</strong> <?php echo $room['capacity']; ?> คน</p>

<p><strong>📝 รายละเอียด:</strong> <?php echo $room['description']; ?></p>

</div>

<div class="actions">

<a href="create.php?room_id=<?= $room_id ?>" class="btn btn-book">
จองห้องนี้
</a>

<a href="index.php" class="btn-back">
← กลับ
</a>

</div>

</div>

</body>
</html>