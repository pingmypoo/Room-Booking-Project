<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'user') {
    header("Location: ../auth/login.php");
    exit();
}

$name = $_SESSION['user_name'];
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>User Dashboard</title>
    <link rel="stylesheet" href="../public/style.css">
</head>
<body>

<div class="dashboard-container">
    <div class="dashboard-card">
        <h2>ยินดีต้อนรับ, <?= htmlspecialchars($name) ?> 👋</h2>
        <p>คุณเข้าสู่ระบบในฐานะผู้ใช้งาน</p>

        <div class="dashboard-actions">
            <a href="../booking/index.php" class="btn-login">จองห้องประชุม</a>
            <br><br>
            <a href="../auth/logout.php" class="btn-logout">ออกจากระบบ</a>
        </div>
    </div>
</div>

</body>
</html>

