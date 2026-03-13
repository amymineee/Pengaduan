<?php
require '../config/connection.php';
$pdo->prepare("UPDATE pengaduan SET status=? WHERE id=?")
->execute([$_GET['status'],$_GET['id']]);
header("Location:dashboard.php");
?>