<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
include "../config/db_connect.php";

$month = date("m");
$year = date("Y");
$daysInMonth = cal_days_in_month(CAL_GREGORIAN, $month, $year);

$sql = "SELECT booking_date, status 
        FROM bookings 
        WHERE MONTH(booking_date) = :month 
        AND YEAR(booking_date) = :year";

$stmt = $pdo->prepare($sql);
$stmt->bindParam(':month', $month, PDO::PARAM_INT);
$stmt->bindParam(':year', $year, PDO::PARAM_INT);
$stmt->execute();
$bookings = [];
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $date = $row['booking_date'];
    $status = $row['status'];

    // ถ้าวันนั้นมี approved ให้ถือว่าสำคัญสุด
    if ($status == 'approved') {
        $bookings[$date] = 'approved';
    } 
    // ถ้ายังไม่มีค่าในวันนั้น ให้ใส่ค่าเข้าไป
    elseif (!isset($bookings[$date])) {
        $bookings[$date] = $status;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Room Booking Calendar</title>
    <style>
        body {
            font-family: Arial;
            text-align: center;
            background: #f4f6f9;
        }

        table {
            margin: 30px auto;
            border-collapse: collapse;
        }

        th, td {
            width: 100px;
            height: 80px;
            border: 1px solid #ccc;
        }

        th {
            background: #333;
            color: white;
        }

        .available { background: #b6fcb6; }
        .pending { background: #ffeaa7; }
        .approved { background: #ff7675; color: white; }
        .rejected { background: #dfe6e9; }
        .cancelled { background: #b2bec3; color: white; }
    </style>
</head>
<body>

<h2>Calendar <?php echo $month . "/" . $year; ?></h2>

<table>
<tr>
    <th>Sun</th><th>Mon</th><th>Tue</th>
    <th>Wed</th><th>Thu</th><th>Fri</th><th>Sat</th>
</tr>
<tr>

<?php
$firstDay = date("w", strtotime("$year-$month-01"));

for ($i = 0; $i < $firstDay; $i++) {
    echo "<td></td>";
}

for ($day = 1; $day <= $daysInMonth; $day++) {

    $currentDate = "$year-$month-" . str_pad($day, 2, "0", STR_PAD_LEFT);
    $class = "available";

    if (isset($bookings[$currentDate])) {
        $class = $bookings[$currentDate]; // ใช้ชื่อ status ตรงๆ
    }

    echo "<td class='$class'>$day</td>";

    if (date("w", strtotime($currentDate)) == 6) {
        echo "</tr><tr>";
    }
}
?>

</tr>
</table>

<p>
🟢 Available  
🟡 Pending  
🔴 Approved  
⚪ Rejected  
⚫ Cancelled
</p>

</body>
</html>