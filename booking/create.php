<?php
session_start();

// เช็คสิทธิ์
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'user') {
    header("Location: ../auth/login.php");
    exit();
}

require_once "../config/db_connect.php";

// เช็คว่ามี room_id ส่งมาหรือไม่
if (!isset($_GET['room_id'])) {
    header("Location: index.php");
    exit();
}

$room_id = $_GET['room_id'];

// ดึงข้อมูลห้อง
$stmt = $pdo->prepare("SELECT * FROM rooms WHERE id = ?");
$stmt->execute([$room_id]);
$room = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$room) {
    echo "ไม่พบข้อมูลห้อง";
    exit();
}

$message = "";

// เมื่อกด submit
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $booking_date = $_POST['booking_date'];
    $start_time = $_POST['start_time'];
    $end_time = $_POST['end_time'];
    $purpose = $_POST['purpose'];
    $user_id = $_SESSION['user_id'];

    // ❌ ป้องกันจองย้อนหลัง
    if ($booking_date < date("Y-m-d")) {
        $message = "❌ ไม่สามารถจองย้อนหลังได้";
    }

    // ❌ ป้องกันเวลาเริ่มมากกว่าเวลาสิ้นสุด
    elseif ($start_time >= $end_time) {
        $message = "❌ เวลาเริ่มต้องน้อยกว่าเวลาสิ้นสุด";
    }

    else {

        // เช็คเวลาชน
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
            $message = "❌ เวลานี้มีการจองแล้ว กรุณาเลือกเวลาใหม่";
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

            $message = "✅ จองสำเร็จ รอการอนุมัติจากผู้ดูแล";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>จองห้อง</title>
    <link rel="stylesheet" href="../public/style.css">
</head>
<body>

<div class="page-wrapper">
    <div class="booking-card">

        <h2>จองห้อง: <span><?= htmlspecialchars($room['room_name']) ?></span></h2>

        <?php if ($message): ?>
            <div class="alert <?= strpos($message, '❌') !== false ? 'alert-error' : 'alert-success' ?>">
                <?= htmlspecialchars($message) ?>
            </div>
        <?php endif; ?>

        <form method="POST">

            <div class="form-group">
                <label>วันที่</label>
                <input type="date" 
                       name="booking_date"
                       min="<?= date('Y-m-d') ?>"
                       required>
            </div>

            <div class="form-group">
                <label>เวลาเริ่ม</label>
                <input type="time" name="start_time" required>
            </div>

            <div class="form-group">
                <label>เวลาสิ้นสุด</label>
                <input type="time" name="end_time" required>
            </div>

            <div class="form-group">
                <label>วัตถุประสงค์</label>
                <textarea name="purpose" rows="3" required></textarea>
            </div>

            <button type="submit" class="btn-primary">
                ยืนยันการจอง
            </button>

        </form>

        <a href="room_detail.php?id=<?= $room_id ?>" class="btn-back">
            ← กลับ
        </a>

    </div>
</div>

</body>
</html>