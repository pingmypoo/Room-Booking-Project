<?php
require_once "../middleware/check_admin.php";
require_once "../config/db_connect.php";

$keyword = $_GET['search'] ?? '';

$stmt = $pdo->prepare("SELECT * FROM rooms WHERE name LIKE ?");
$stmt->execute(["%$keyword%"]);
$rooms = $stmt->fetchAll();
?>

<h2>รายการห้อง</h2>

<form method="GET">
    <input type="text" name="search" placeholder="ค้นหาชื่อห้อง">
    <button type="submit">ค้นหา</button>
</form>

<a href="create.php">+ เพิ่มห้อง</a>

<table border="1">
<tr>
    <th>ชื่อห้อง</th>
    <th>ความจุ</th>
    <th>สถานะ</th>
    <th>จัดการ</th>
</tr>

<?php foreach($rooms as $room): ?>
<tr>
    <td><?= $room['name'] ?></td>
    <td><?= $room['capacity'] ?></td>
    <td><?= $room['status'] ? 'เปิดใช้งาน' : 'ปิดใช้งาน' ?></td>
    <td>
        <a href="edit.php?id=<?= $room['id'] ?>">แก้ไข</a>
        <a href="delete.php?id=<?= $room['id'] ?>" onclick="return confirm('ลบใช่ไหม?')">ลบ</a>
    </td>
</tr>
<?php endforeach; ?>
</table>