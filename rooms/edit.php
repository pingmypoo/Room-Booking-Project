<?php
$stmt = $pdo->prepare("UPDATE rooms SET name=?, capacity=?, description=?, status=? WHERE id=?");
$stmt->execute([$name, $capacity, $description, $status, $id]);
?>