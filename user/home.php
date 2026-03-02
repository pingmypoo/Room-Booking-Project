<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}
?>

<h1>User Home</h1>
<p>Hi! <?php echo $_SESSION['user_name']; ?></p>

<a href="../auth/logout.php">Logout</a>