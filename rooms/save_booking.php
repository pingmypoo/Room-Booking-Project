
<?php

$name = $_POST['name'];
$phone = $_POST['phone'];
$date = $_POST['date'];
$time = $_POST['time'];

echo "<h2>จองสำเร็จ</h2>";
echo "ชื่อ: " . $name . "<br>";
echo "เบอร์โทร: " . $phone . "<br>";
echo "วันที่: " . $date . "<br>";
echo "เวลา: " . $time . "<br>";

?>
