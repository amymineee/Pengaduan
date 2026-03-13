<?php
session_start();
if(!isset($_SESSION['admin'])){
header("Location: login.php");
exit;
}

require '../config/connection.php';

/* TAMBAH */
if(isset($_POST['simpan'])){
$judul = $_POST['judul'];
$isi   = $_POST['isi'];

$pdo->prepare("INSERT INTO pengumuman(judul,isi,tanggal) VALUES(?,?,NOW())")
->execute([$judul,$isi]);

header("Location: tambah.php?success=1");
exit;
}

/* HAPUS */
if(isset($_GET['hapus'])){
$id = $_GET['hapus'];
$pdo->prepare("DELETE FROM pengumuman WHERE id=?")->execute([$id]);
header("Location: tambah.php?hapus=1");
exit;
}

/* AMBIL DATA EDIT */
$editData = null;
if(isset($_GET['edit'])){
$id = $_GET['edit'];
$stmt = $pdo->prepare("SELECT * FROM pengumuman WHERE id=?");
$stmt->execute([$id]);
$editData = $stmt->fetch();
}

/* UPDATE */
if(isset($_POST['update'])){
$id    = $_POST['id'];
$judul = $_POST['judul'];
$isi   = $_POST['isi'];

$pdo->prepare("UPDATE pengumuman SET judul=?, isi=? WHERE id=?")
->execute([$judul,$isi,$id]);

header("Location: tambah.php?update=1");
exit;
}

$data = $pdo->query("SELECT * FROM pengumuman ORDER BY id DESC")->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
<title>Kelola Pengumuman</title>
<link rel="stylesheet" href="../assets/style.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
body{display:flex;}
.main{flex:1;padding:30px;}

.main h2{
margin-bottom:30px;
padding-bottom:10px;
border-bottom:1px solid #334155;
}
.card h3{
margin-bottom:20px;
font-size:18px;
}

form{
margin-top:10px;
}

input,textarea{
width:100%;
padding:12px;
margin-bottom:15px;
border-radius:8px;
border:none;
background:#0f172a;
color:white;
}

textarea{height:120px;}

.btn-save{background:#22c55e;color:white;padding:10px 20px;border:none;border-radius:8px;cursor:pointer;font-weight:600;}
.btn-update{background:#3b82f6;color:white;padding:10px 20px;border:none;border-radius:8px;cursor:pointer;font-weight:600;}
</style>
</head>

<body>

<div class="sidebar">
<h2>School</h2>
<a href="dashboard.php">Dashboard</a>
<a href="tambah.php">Kelola Pengumuman</a>
<a href="logout.php" class="btn btn-red">Logout</a>
</div>

<div class="main">

<h2>Kelola Pengumuman</h2>

<div class="card">
<h3><?= $editData ? "Edit Pengumuman" : "Tambah Pengumuman" ?></h3>

<form method="POST">

<?php if($editData): ?>
<input type="hidden" name="id" value="<?= $editData['id'] ?>">
<?php endif; ?>

<input type="text" name="judul" placeholder="Judul Pengumuman"
value="<?= $editData['judul'] ?? '' ?>" required>

<textarea name="isi" placeholder="Isi pengumuman..." required><?= $editData['isi'] ?? '' ?></textarea>

<?php if($editData): ?>
<button type="submit" name="update" class="btn-update">Update Pengumuman</button>
<?php else: ?>
<button type="submit" name="simpan" class="btn-save">Simpan Pengumuman</button>
<?php endif; ?>

</form>
</div>

<div class="card">
<h3>Daftar Pengumuman</h3>

<table>
<tr>
<th>Judul</th>
<th>Isi</th>
<th>Tanggal</th>
<th>Aksi</th>
</tr>

<?php foreach($data as $row): ?>
<tr>
<td><?= htmlspecialchars($row['judul']) ?></td>
<td><?= htmlspecialchars($row['isi']) ?></td>
<td><?= date('d M Y', strtotime($row['tanggal'])) ?></td>
<td>
<a href="?edit=<?= $row['id'] ?>" class="btn btn-blue">Edit</a>
<a href="?hapus=<?= $row['id'] ?>" class="btn btn-red"
onclick="return confirm('Yakin hapus pengumuman?')">Hapus</a>
</td>
</tr>
<?php endforeach; ?>

</table>

</div>

</div>

<?php if(isset($_GET['success'])): ?>
<script>
Swal.fire({icon:'success',title:'Berhasil!',text:'Pengumuman ditambahkan 🎉',
background:'#1e293b',color:'#e2e8f0',confirmButtonColor:'#22c55e',timer:2000,showConfirmButton:false});
</script>
<?php endif; ?>

<?php if(isset($_GET['update'])): ?>
<script>
Swal.fire({icon:'success',title:'Diupdate!',text:'Pengumuman berhasil diperbarui ✨',
background:'#1e293b',color:'#e2e8f0',confirmButtonColor:'#3b82f6',timer:2000,showConfirmButton:false});
</script>
<?php endif; ?>

<?php if(isset($_GET['hapus'])): ?>
<script>
Swal.fire({icon:'success',title:'Dihapus!',text:'Pengumuman berhasil dihapus 🗑',
background:'#1e293b',color:'#e2e8f0',confirmButtonColor:'#ef4444',timer:2000,showConfirmButton:false});
</script>
<?php endif; ?>

</body>
</html>