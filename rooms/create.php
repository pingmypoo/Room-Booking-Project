<?php
require_once "../middleware/check_admin.php";
require_once "../config/db_connect.php";

$errors = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST['name']);
    $capacity = $_POST['capacity'];
    $description = trim($_POST['description']);
    $status = $_POST['status'];

    // ✅ Validation
    if (empty($name)) $errors[] = "กรุณากรอกชื่อห้อง";
    if (strlen($name) > 100) $errors[] = "ชื่อห้องต้องไม่เกิน 100 ตัวอักษร";

    if (!is_numeric($capacity) || $capacity <= 0) {
        $errors[] = "ความจุต้องเป็นตัวเลขและมากกว่า 0";
    }

    if (!in_array($status, ['0','1'])) {
        $errors[] = "สถานะไม่ถูกต้อง";
    }

    $imagesCount = count(array_filter($_FILES['images']['name']));
    if ($imagesCount < 3) {
        $errors[] = "ต้องอัปโหลดอย่างน้อย 3 รูป";
    }

    if (empty($errors)) {

        // ✅ Insert ห้อง
        $stmt = $pdo->prepare("INSERT INTO rooms (name, capacity, description, status) VALUES (?, ?, ?, ?)");
        $stmt->execute([$name, $capacity, $description, $status]);
        $room_id = $pdo->lastInsertId();

        $allowed = ['jpg','jpeg','png'];
        $uploadPath = "../uploads/rooms/";

        foreach ($_FILES['images']['tmp_name'] as $key => $tmp) {

            if ($_FILES['images']['error'][$key] !== 0) continue;

            $ext = strtolower(pathinfo($_FILES['images']['name'][$key], PATHINFO_EXTENSION));

            if (!in_array($ext, $allowed)) {
                die("อนุญาตเฉพาะ JPG / PNG เท่านั้น");
            }

            if ($_FILES['images']['size'][$key] > 2 * 1024 * 1024) {
                die("ไฟล์ต้องไม่เกิน 2MB");
            }

            // ✅ เปลี่ยนชื่อไฟล์
            $newName = uniqid("room_", true) . "." . $ext;
            $destination = $uploadPath . $newName;

            // ✅ Resize รูป
            if ($ext == 'jpg' || $ext == 'jpeg') {
                $source = imagecreatefromjpeg($tmp);
            } else {
                $source = imagecreatefrompng($tmp);
            }

            $width = imagesx($source);
            $height = imagesy($source);

            $newWidth = 800;
            $newHeight = floor($height * ($newWidth / $width));

            $resized = imagecreatetruecolor($newWidth, $newHeight);
            imagecopyresampled($resized, $source, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);

            if ($ext == 'jpg' || $ext == 'jpeg') {
                imagejpeg($resized, $destination, 85);
            } else {
                imagepng($resized, $destination);
            }

            imagedestroy($source);
            imagedestroy($resized);

            // ✅ บันทึก DB
            $stmt = $pdo->prepare("INSERT INTO room_images (room_id, image_name) VALUES (?, ?)");
            $stmt->execute([$room_id, $newName]);
        }

        header("Location: index.php");
        exit();
    }
}
?>

<h2>เพิ่มห้อง</h2>

<?php foreach($errors as $error): ?>
<p style="color:red"><?= $error ?></p>
<?php endforeach; ?>

<form method="POST" enctype="multipart/form-data">
    ชื่อห้อง: <input type="text" name="name"><br><br>
    ความจุ: <input type="number" name="capacity"><br><br>
    รายละเอียด:<br>
    <textarea name="description"></textarea><br><br>
    สถานะ:
    <select name="status">
        <option value="1">เปิดใช้งาน</option>
        <option value="0">ปิดใช้งาน</option>
    </select><br><br>
    รูปภาพ (เลือกได้หลายรูป):
    <input type="file" name="images[]" multiple><br><br>
    <button type="submit">บันทึก</button>
</form>