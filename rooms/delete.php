<?php
require_once "../middleware/check_admin.php";
require_once "../config/db_connect.php";

$id = $_GET['id'];

$stmt = $pdo->prepare("DELETE FROM rooms WHERE id=?");
$stmt->execute([$id]);

header("Location: index.php");