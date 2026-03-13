<?php
require '../config/connection.php';
$pdo->prepare("DELETE FROM pengaduan WHERE id=?")
->execute([$_GET['id']]);
header("Location:dashboard.php");
?>