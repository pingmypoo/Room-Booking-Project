<?php
include '../config/db_connect.php';

$name = $_POST['name'];
$phone = $_POST['phone'];
$date = $_POST['date'];
$time = $_POST['time'];

$sql = "INSERT INTO bookings (name, phone, date, time)
        VALUES (:name, :phone, :date, :time)";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    ':name' => $name,
    ':phone' => $phone,
    ':date' => $date,
    ':time' => $time
]);

echo "<h2>จองสำเร็จ</h2>";
?>
