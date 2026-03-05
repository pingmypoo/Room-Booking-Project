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
<html>
<head>
    <title>รายละเอียดห้อง</title>
    <style>
        body {
            font-family: Arial;
            background: linear-gradient(135deg,#4e73df,#1cc88a);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .card {
            background: white;
            padding: 30px;
            border-radius: 15px;
            width: 400px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }

        h2 {
            margin-bottom: 20px;
        }

        a {
            color: #4e73df;
            text-decoration: none;
        }

        .btn {
            display: inline-block;
            margin-top: 15px;
            padding: 10px 20px;
            background: #4e73df;
            color: white;
            border-radius: 8px;
        }
    </style>
</head>
<body>

<div class="card">
    <h2><?php echo $room['room_name']; ?></h2>
<?php if(!empty($images)): ?>
<div style="display:flex; gap:10px; flex-wrap:wrap; margin-bottom:15px;">
<?php foreach($images as $img): ?>
<img src="../uploads/rooms/<?= $img['image_path'] ?>" style="width:120px;border-radius:8px;">
<?php endforeach; ?>
</div>
<?php endif; ?>
    <p><strong>ความจุ:</strong> <?php echo $room['capacity']; ?> คน</p>
    <p><strong>รายละเอียด:</strong> <?php echo $room['description']; ?></p>

  <?php $room_id = $_GET['id'] ?? 0; ?>

<a href="create.php?room_id=<?= $room_id ?>" class="btn btn-primary">
    จองห้องนี้
</a>
    <br><br>
    <a href="index.php">← กลับ</a>
</div>

</body>
</html>