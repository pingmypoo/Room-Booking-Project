<?php
require_once "../middleware/check_admin.php";
require_once "../config/db_connect.php";

if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM rooms WHERE id=?");
    $stmt->execute([$_GET['delete']]);
    header("Location: manage_rooms.php");
    exit;
}

$stmt = $pdo->query("SELECT * FROM rooms ORDER BY id ASC");
$rooms = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>จัดการห้อง</title>

<style>
body {
    font-family: Arial, sans-serif;
    background: #f4f6f9;
    margin: 0;
    padding: 30px;
}

.container {
    max-width: 1100px;
    margin: auto;
}

.header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
}

h2 {
    margin: 0;
}

.btn {
    padding: 8px 14px;
    border-radius: 6px;
    text-decoration: none;
    font-size: 14px;
    color: white;
}

.btn-add { background: #1cc88a; }
.btn-edit { background: #4e73df; }
.btn-delete { background: #e74a3b; }
.btn-back { background: #858796; }

table {
    width: 100%;
    border-collapse: collapse;
    background: white;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 5px 15px rgba(0,0,0,0.08);
}

th {
    background: #4e73df;
    color: white;
    padding: 12px;
    text-align: center;
}

td {
    padding: 12px;
    border-bottom: 1px solid #eee;
    text-align: center;
}

tr:hover {
    background: #f8f9fc;
}

img.room-img {
    width: 80px;
    height: 60px;
    object-fit: cover;
    border-radius: 6px;
}

.badge {
    padding: 4px 8px;
    border-radius: 12px;
    font-size: 12px;
    color: white;
}

.active { background: #1cc88a; }
.inactive { background: #e74a3b; }

.actions a {
    margin: 0 4px;
}
</style>
</head>
<body>

<div class="container">

    <div class="header">
        <h2>🏢 จัดการห้องประชุม</h2>
        <a href="add_room.php" class="btn btn-add">➕ เพิ่มห้องใหม่</a>
    </div>

    <table>
        <tr>
            <th>ID</th>
            <th>รูป</th>
            <th>ชื่อห้อง</th>
            <th>ความจุ</th>
            <th>สถานที่</th>
            <th>สถานะ</th>
            <th>จัดการ</th>
        </tr>

        <?php if (!empty($rooms)): ?>
            <?php foreach ($rooms as $room): ?>
                <tr>
                    <td><?= $room['id'] ?></td>

                    <td>
                        <?php if (!empty($room['image'])): ?>
                            <img class="room-img" src="../uploads/rooms/<?= $room['image'] ?>">
                        <?php else: ?>
                            -
                        <?php endif; ?>
                    </td>

                    <td><?= htmlspecialchars($room['room_name']) ?></td>
                    <td><?= $room['capacity'] ?> คน</td>
                    <td><?= htmlspecialchars($room['location']) ?></td>

                    <td>
                        <span class="badge <?= $room['status'] ?>">
                            <?= $room['status'] ?>
                        </span>
                    </td>

                    <td class="actions">
                        <a href="add_room.php?id=<?= $room['id'] ?>" 
                           class="btn btn-edit">✏ แก้ไข</a>

                        <a href="?delete=<?= $room['id'] ?>" 
                           class="btn btn-delete"
                           onclick="return confirm('ยืนยันการลบห้องนี้?')">
                           🗑 ลบ
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="7">ไม่มีข้อมูลห้อง</td>
            </tr>
        <?php endif; ?>
    </table>

    <br>
    <a href="dashboard.php" class="btn btn-back">⬅ กลับ Dashboard</a>

</div>

</body>
</html>