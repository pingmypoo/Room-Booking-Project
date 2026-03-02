<?php
require_once "../middleware/check_admin.php";
require_once "../config/db_connect.php";

$keyword = $_GET['search'] ?? '';

$stmt = $pdo->prepare("SELECT * FROM rooms WHERE name LIKE ?");
$stmt->execute(["%$keyword%"]);
$rooms = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>จัดการห้อง</title>
    <link rel="stylesheet" href="../public/style.css">
</head>
<body>

<div class="rooms-container">
    <div class="rooms-card">
        <h2>จัดการห้องประชุม</h2>

        <form method="GET" class="search-form">
            <input type="text" name="search" placeholder="ค้นหาชื่อห้อง" value="<?= htmlspecialchars($keyword) ?>">
            <button type="submit" class="btn-login">ค้นหา</button>
        </form>

        <a href="create.php" class="btn-create">+ เพิ่มห้อง</a>

        <table class="rooms-table">
            <thead>
                <tr>
                    <th>ชื่อห้อง</th>
                    <th>ความจุ</th>
                    <th>สถานะ</th>
                    <th>จัดการ</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($rooms): ?>
                    <?php foreach($rooms as $room): ?>
                        <tr>
                            <td><?= htmlspecialchars($room['name']) ?></td>
                            <td><?= htmlspecialchars($room['capacity']) ?> คน</td>
                            <td>
                                <?= $room['status'] ? 'เปิดใช้งาน' : 'ปิดใช้งาน' ?>
                            </td>
                            <td>
                                <a href="edit.php?id=<?= $room['id'] ?>" class="btn-edit">แก้ไข</a>
                                <a href="delete.php?id=<?= $room['id'] ?>" 
                                   class="btn-delete"
                                   onclick="return confirm('ลบใช่ไหม?')">
                                   ลบ
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4">ไม่พบข้อมูลห้อง</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

    </div>
</div>

</body>
</html>
