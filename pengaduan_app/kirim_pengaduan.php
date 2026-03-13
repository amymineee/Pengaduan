<?php
require 'config/connection.php';
if($_POST){
$stmt=$pdo->prepare("INSERT INTO pengaduan(nama,kategori,judul) VALUES(?,?,?)");
$stmt->execute([$_POST['nama'],$_POST['kategori'],$_POST['judul']]);
echo "<script>alert('Pengaduan berhasil dikirim!')</script>";
}
?>
<link rel="stylesheet" href="assets/style.css">
<div class="container">
<h2>Kirim Pengaduan</h2>
<form method="POST">
<input type="text" name="nama" placeholder="Nama" required>
<input type="text" name="kategori" placeholder="Kategori" required>
<input type="text" name="judul" placeholder="Judul Pengaduan" required>
<button type="submit">Kirim</button>
</form>
<a href="index.php">Kembali</a>
</div>