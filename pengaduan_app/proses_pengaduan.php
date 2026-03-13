<?php
require 'config/connection.php';

if($_SERVER["REQUEST_METHOD"] == "POST"){

$nama = $_POST['nama'];
$kategori = $_POST['kategori'];
$judul = $_POST['judul'];
$isi = $_POST['isi'];

$stmt = $pdo->prepare("INSERT INTO pengaduan (nama,kategori,judul,isi,status,tanggal) VALUES (?,?,?,?,?,NOW())");

$sukses = $stmt->execute([
$nama,
$kategori,
$judul,
$isi,
'Menunggu'
]);

if($sukses){
header("Location: mahasiswa.php?success=1");
exit;
}else{
echo "Gagal mengirim pengaduan.";
}

}
?>