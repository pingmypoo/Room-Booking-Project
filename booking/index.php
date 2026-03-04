
<?php
require_once "../middleware/check_user.php";
require_once "../config/db_connect.php";

$stmt = $pdo->query("SELECT * FROM rooms WHERE status = 'active'");
$rooms = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>จองห้องประชุม</title>
    <link rel="stylesheet" href="../public/style.css">
</head>
<body>

<div class="rooms-container">
    <div class="rooms-card">
        <h2>จองห้องประชุม</h2>

        <table class="rooms-table">
            <thead>
                <tr>
                    <th>ชื่อห้อง</th>
                    <th>ความจุ</th>
                    <th>จอง</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($rooms as $room): ?>
                    <tr>
                        <td><?= htmlspecialchars($room['name']) ?></td>
                        <td><?= $room['capacity'] ?> คน</td>
                        <td>
                            <a href="../rooms/book.php?id=<?= $room['id'] ?>" class="btn-edit">
                                จอง
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <br>
        <a href="../user/home.php" class="btn-logout">กลับหน้าหลัก</a>

    </div>
</div>

</body>
</html>
