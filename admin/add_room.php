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
$images = [];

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

        // ดึงรูปทั้งหมดของห้อง
        $stmt = $pdo->prepare("SELECT * FROM room_images WHERE room_id = ?");
        $stmt->execute([$id]);
        $images = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
// ลบรูป
if(isset($_POST['delete_image'])){

    $image_id = $_POST['delete_image'];

    // ดึงชื่อไฟล์
    $stmt = $pdo->prepare("SELECT image_path FROM room_images WHERE id=?");
    $stmt->execute([$image_id]);
    $img = $stmt->fetch();

    if($img){

        $file = __DIR__."/../uploads/rooms/".$img['image_path'];

        if(file_exists($file)){
            unlink($file); // ลบไฟล์จริง
        }

        // ลบจาก database
        $stmt = $pdo->prepare("DELETE FROM room_images WHERE id=?");
        $stmt->execute([$image_id]);
    }

    header("Location: add_room.php?id=".$id);
    exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $room_name = $_POST['room_name'];
    $description = $_POST['description'];
    $capacity = $_POST['capacity'];
    $location = $_POST['location'];
    $status = $_POST['status'];

    if ($isEdit) {

        $stmt = $pdo->prepare("
            UPDATE rooms 
            SET room_name=?, description=?, capacity=?, location=?, status=?, updated_at=NOW()
            WHERE id=?
        ");

        $stmt->execute([
            $room_name,
            $description,
            $capacity,
            $location,
            $status,
            $id
        ]);

        $room_id = $id;

    } else {

        $stmt = $pdo->prepare("
            INSERT INTO rooms (room_name, description, capacity, location, status)
            VALUES (?, ?, ?, ?, ?)
        ");

        $stmt->execute([
            $room_name,
            $description,
            $capacity,
            $location,
            $status
        ]);

        $room_id = $pdo->lastInsertId();
    }

    // ------------------
    // Upload Images
    // ------------------

    if(isset($_FILES['images']) && !empty($_FILES['images']['name'][0])){

        $uploadDir = __DIR__ . "/../uploads/rooms/";

        if(!is_dir($uploadDir)){
            mkdir($uploadDir,0777,true);
        }

        foreach($_FILES['images']['tmp_name'] as $key => $tmp_name){

            if($_FILES['images']['error'][$key] == 0){

                $ext = strtolower(pathinfo($_FILES['images']['name'][$key], PATHINFO_EXTENSION));

                $allowed = ['jpg','jpeg','png','webp'];

                if(!in_array($ext,$allowed)){
                    continue;
                }

                $filename = time()."_".$key.".".$ext;

                $targetFile = $uploadDir.$filename;

                if(move_uploaded_file($tmp_name,$targetFile)){

                    $stmt = $pdo->prepare("
                        INSERT INTO room_images(room_id,image_path)
                        VALUES(?,?)
                    ");

                    $stmt->execute([$room_id,$filename]);

                }

            }

        }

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
body{
font-family:Arial;
background:#f4f6f9;
margin:0;
padding:30px;
}

.card{
max-width:800px;
margin:auto;
background:white;
padding:25px;
border-radius:10px;
box-shadow:0 5px 20px rgba(0,0,0,0.1);
}

.form-row{
display:flex;
gap:20px;
}

.form-group{
flex:1;
margin-bottom:15px;
}

label{
font-weight:bold;
display:block;
margin-bottom:5px;
}

input,textarea,select{
width:100%;
padding:8px;
border-radius:6px;
border:1px solid #ccc;
}

textarea{
height:100px;
}

.room-preview{
display:flex;
gap:10px;
flex-wrap:wrap;
}

.room-preview img{
width:120px;
border-radius:8px;
border:1px solid #ddd;
}

.btn{
padding:8px 15px;
border-radius:6px;
text-decoration:none;
color:white;
border:none;
cursor:pointer;
}

.btn-save{
background:#1cc88a;
}

.btn-back{
background:#858796;
}

.actions{
margin-top:15px;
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
<input type="file" name="images[]" multiple accept="image/*">

<?php if(!empty($images)): ?>
<div class="room-preview">

<?php foreach($images as $img): ?>

<div class="image-box">

<img src="../uploads/rooms/<?= htmlspecialchars($img['image_path']) ?>">

<button
type="submit"
name="delete_image"
value="<?= $img['id'] ?>"
class="delete-img"
onclick="return confirm('ต้องการลบรูปนี้หรือไม่?')"
>
×
</button>

</div>

<?php endforeach; ?>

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