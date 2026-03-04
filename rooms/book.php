
<?php include '../layouts/header.php'; ?>

<h2>แบบฟอร์มจองห้อง</h2>

<form action="save_booking.php" method="POST">
    
    <label>ชื่อผู้จอง:</label><br>
    <input type="text" name="name" required><br><br>

    <label>เบอร์โทร:</label><br>
    <input type="text" name="phone" required><br><br>

    <label>วันที่จอง:</label><br>
    <input type="date" name="date" required><br><br>

    <label>เวลาที่จอง:</label><br>
    <input type="time" name="time" required><br><br>

    <button type="submit">ยืนยันการจอง</button>

</form>

<?php include '../layouts/footer.php'; ?>
