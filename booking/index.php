<?php
session_start();
require_once '../config/db.php'; // ไฟล์เชื่อมต่อฐานข้อมูล

// ดึงเฉพาะห้องที่ active
$stmt = $pdo->prepare("SELECT * FROM rooms WHERE status = 'active'");
$stmt->execute();
$rooms = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>จองห้องประชุม</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #4e73df, #1cc88a);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .card {
            background: #fff;
            padding: 25px;
            border-radius: 12px;
            width: 350px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            text-align: center;
        }

        h2 {
            margin-bottom: 15px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #4e73df;
            color: white;
            padding: 8px;
        }

        td {
            padding: 8px;
            border-bottom: 1px solid #ddd;
        }

        a.book-btn {
            color: #4e73df;
            text-decoration: none;
            font-weight: bold;
        }

        .back-btn {
            display: inline-block;
            margin-top: 15px;
            padding: 8px 15px;
            background: #e74a3b;
            color: white;
            border-radius: 6px;
            text-decoration: none;
        }

        .no-data {
            padding: 10px;
            color: #888;
        }
    </style>
</head>
<body>

<div class="card">
    <h2>จองห้องประชุม</h2>

    <table>
        <tr>
            <th>ชื่อห้อง</th>
            <th>ความจุ</th>
            <th>จอง</th>
        </tr>

        <?php if (count($rooms) > 0): ?>
            <?php foreach ($rooms as $room): ?>
                <tr>
                    <td><?= htmlspecialchars($room['room_name']) ?></td>
                    <td><?= htmlspecialchars($room['capacity']) ?> คน</td>
                    <td>
                        <a class="book-btn" href="create.php?room_id=<?= $room['id'] ?>">
                            จอง
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="3" class="no-data">ไม่มีห้องว่าง</td>
            </tr>
        <?php endif; ?>
    </table>

    <a href="../user/home.php" class="back-btn">กลับหน้าหลัก</a>
</div>

</body>
</html>
