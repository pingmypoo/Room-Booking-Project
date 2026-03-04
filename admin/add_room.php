<?php
require_once "../middleware/check_admin.php";
require_once "../config/db_connect.php";

$id = $_GET['id'] ?? null;
$isEdit = false;

$room_name = "";
$description = "";
$capacity = "";
$location = "";
$status = "active";
$image = "";

if ($id) {
    $isEdit = true;
    $stmt = $pdo->prepare("SELECT * FROM rooms WHERE id = ?");
    $stmt->execute([$id]);
    $room = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($room) {
        $room_name = $room['room_name'];
        $description = $room['description'];
        $capacity = $room['capacity'];
        $location = $room['location'];
        $status = $room['status'];
        $image = $room['image'];
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $room_name = $_POST['room_name'];
    $description = $_POST['description'];
    $capacity = $_POST['capacity'];
    $location = $_POST['location'];
    $status = $_POST['status'];

    if (!empty($_FILES['image']['name'])) {
        $filename = time() . "_" . $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], "../uploads/rooms/" . $filename);
    } else {
        $filename = $image;
    }

    if ($isEdit) {
        $stmt = $pdo->prepare("
            UPDATE rooms 
            SET room_name=?, description=?, capacity=?, location=?, status=?, image=?, updated_at=NOW()
            WHERE id=?
        ");
        $stmt->execute([$room_name, $description, $capacity, $location, $status, $filename, $id]);
    } else {
        $stmt = $pdo->prepare("
            INSERT INTO rooms (room_name, description, capacity, location, status, image, created_at, updated_at)
            VALUES (?, ?, ?, ?, ?, ?, NOW(), NOW())
        ");
        $stmt->execute([$room_name, $description, $capacity, $location, $status, $filename]);
    }

    header("Location: manage_rooms.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title><?= $isEdit ? "แก้ไขห้อง" : "เพิ่มห้องใหม่" ?></title>

<style>
body {
    font-family: Arial;
    background: #f4f6f9;
    margin: 0;
    padding: 30px;
}

.card {
    max-width: 800px;
    margin: auto;
    background: white;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.1);
}

h2 {
    margin-top: 0;
}

.form-row {
    display: flex;
    gap: 20px;
}

.form-group {
    flex: 1;
    margin-bottom: 15px;
}

label {
    font-weight: bold;
    display: block;
    margin-bottom: 5px;
}

input, textarea, select {
    width: 100%;
    padding: 8px;
    border-radius: 6px;
    border: 1px solid #ccc;
}

textarea {
    height: 100px;
}

.room-preview {
    margin-top: 10px;
}

.room-preview img {
    width: 150px;
    border-radius: 8px;
}

.btn {
    padding: 8px 15px;
    border-radius: 6px;
    text-decoration: none;
    color: white;
    border: none;
    cursor: pointer;
}

.btn-save {
    background: #1cc88a;
}

.btn-back {
    background: #858796;
}

.actions {
    margin-top: 15px;
}
</style>
</head>
<body>

<div class="card">

<h2><?= $isEdit ? "✏ แก้ไขห้อง" : "➕ เพิ่มห้องใหม่" ?></h2>

<form method="POST" enctype="multipart/form-data">

<div class="form-row">
    <div class="form-group">
        <label>ชื่อห้อง</label>
        <input type="text" name="room_name" value="<?= htmlspecialchars($room_name) ?>" required>
    </div>

    <div class="form-group">
        <label>ความจุ (คน)</label>
        <input type="number" name="capacity" value="<?= htmlspecialchars($capacity) ?>" required>
    </div>
</div>

<div class="form-group">
    <label>รายละเอียด</label>
    <textarea name="description" required><?= htmlspecialchars($description) ?></textarea>
</div>

<div class="form-row">
    <div class="form-group">
        <label>สถานที่</label>
        <input type="text" name="location" value="<?= htmlspecialchars($location) ?>" required>
    </div>

    <div class="form-group">
        <label>สถานะ</label>
        <select name="status">
            <option value="active" <?= $status=='active'?'selected':'' ?>>Active</option>
            <option value="inactive" <?= $status=='inactive'?'selected':'' ?>>Inactive</option>
        </select>
    </div>
</div>

<div class="form-group">
    <label>รูปห้อง</label>
    <input type="file" name="image" accept="image/*">

    <?php if($image): ?>
        <div class="room-preview">
            <img src="../uploads/rooms/<?= $image ?>">
        </div>
    <?php endif; ?>
</div>

<div class="actions">
    <button type="submit" class="btn btn-save">💾 บันทึก</button>
    <a href="manage_rooms.php" class="btn btn-back">⬅ กลับ</a>
</div>

</form>

</div>

</body>
</html>