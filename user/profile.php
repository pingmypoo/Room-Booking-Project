<?php
session_start();
require_once "../config/db_connect.php";

// เช็คว่า login หรือยัง
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$errors = [];
$success = "";

// ===== ดึงข้อมูล user ปัจจุบัน =====
$stmt = $pdo->prepare("SELECT * FROM users_id WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

// ===== อัปเดตชื่อ =====
if (isset($_POST['update_profile'])) {

    $name = trim($_POST['name']);

    if (empty($name)) {
        $errors[] = "กรุณากรอกชื่อ";
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare("UPDATE users_id SET name = ?, updated_at = NOW() WHERE id = ?");
        $stmt->execute([$name, $user_id]);

        $_SESSION['user_name'] = $name;
        $success = "อัปเดตข้อมูลสำเร็จ";
    }
}

// ===== เปลี่ยนรหัสผ่าน =====
if (isset($_POST['change_password'])) {

    $old_password = $_POST['old_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    if (!password_verify($old_password, $user['password'])) {
        $errors[] = "รหัสผ่านเดิมไม่ถูกต้อง";
    }

    if (strlen($new_password) < 6) {
        $errors[] = "รหัสผ่านใหม่ต้องอย่างน้อย 6 ตัว";
    }

    if ($new_password !== $confirm_password) {
        $errors[] = "รหัสผ่านใหม่ไม่ตรงกัน";
    }

    if (empty($errors)) {

        $new_hash = password_hash($new_password, PASSWORD_DEFAULT);

        $stmt = $pdo->prepare("UPDATE users_id SET password = ?, updated_at = NOW() WHERE id = ?");
        $stmt->execute([$new_hash, $user_id]);

        $success = "เปลี่ยนรหัสผ่านสำเร็จ";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Profile</title>
</head>
<body>

<h2>ข้อมูลส่วนตัว</h2>

<?php
if (!empty($errors)) {
    foreach ($errors as $error) {
        echo "<p style='color:red;'>$error</p>";
    }
}

if ($success) {
    echo "<p style='color:green;'>$success</p>";
}
?>

<!-- ===== ฟอร์มแก้ไขชื่อ ===== -->
<form method="POST">
    <label>ชื่อ:</label><br>
    <input type="text" name="name" value="<?php echo htmlspecialchars($user['name']); ?>"><br><br>
    <button type="submit" name="update_profile">บันทึกข้อมูล</button>
</form>

<hr>

<!-- ===== ฟอร์มเปลี่ยนรหัสผ่าน ===== -->
<h3>เปลี่ยนรหัสผ่าน</h3>
<form method="POST">
    <label>รหัสผ่านเดิม:</label><br>
    <input type="password" name="old_password"><br><br>

    <label>รหัสผ่านใหม่:</label><br>
    <input type="password" name="new_password"><br><br>

    <label>ยืนยันรหัสผ่านใหม่:</label><br>
    <input type="password" name="confirm_password"><br><br>

    <button type="submit" name="change_password">เปลี่ยนรหัสผ่าน</button>
</form>

<br>
<a href="../auth/logout.php">Logout</a>

</body>
</html>