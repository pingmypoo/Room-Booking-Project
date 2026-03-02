<?php
session_start();
require_once "../config/db_connect.php";

$errors = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm = $_POST['confirm_password'];

    if (empty($name) || empty($email) || empty($password)) {
        $errors[] = "กรุณากรอกข้อมูลให้ครบ";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "รูปแบบอีเมลไม่ถูกต้อง";
    }

    if (strlen($password) < 6) {
        $errors[] = "รหัสผ่านอย่างน้อย 6 ตัว";
    }

    if ($password !== $confirm) {
        $errors[] = "รหัสผ่านไม่ตรงกัน";
    }

    $stmt = $pdo->prepare("SELECT id FROM users_id WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->rowCount() > 0) {
        $errors[] = "อีเมลนี้ถูกใช้แล้ว";
    }

    if (empty($errors)) {

        $hash = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $pdo->prepare("
            INSERT INTO users_id (name, email, password, role, created_at) 
            VALUES (?, ?, ?, 'user', NOW())
        ");
        $stmt->execute([$name, $email, $hash]);

        header("Location: login.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>Register - Room Booking</title>
    <link rel="stylesheet" href="../public/style.css">
</head>
<body>

<div class="login-container">
    <div class="login-card">
        <h2>Room Booking System</h2>
        <p class="subtitle">สมัครสมาชิก</p>

        <?php if (!empty($errors)): ?>
            <div class="error-message">
                <?php foreach ($errors as $error): ?>
                    <div><?= $error ?></div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label>ชื่อ</label>
                <input type="text" name="name" required>
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" required>
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required>
            </div>

            <div class="form-group">
                <label>Confirm Password</label>
                <input type="password" name="confirm_password" required>
            </div>

            <button type="submit" class="btn-login">สมัครสมาชิก</button>
        </form>

        <div class="register-link">
            มีบัญชีแล้ว? <a href="login.php">เข้าสู่ระบบ</a>
        </div>
    </div>
</div>

</body>
</html>
