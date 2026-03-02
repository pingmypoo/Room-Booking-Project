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

    // เช็ค email ซ้ำ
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