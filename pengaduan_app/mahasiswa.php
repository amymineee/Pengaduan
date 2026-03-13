<?php
require 'config/connection.php';

$pengumuman = $pdo->query("SELECT * FROM pengumuman ORDER BY id DESC")->fetchAll();
$daftar = $pdo->query("SELECT kategori, judul, status, tanggal FROM pengaduan ORDER BY id DESC")->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
<title>Portal Mahasiswa</title>
<link rel="stylesheet" href="assets/style.css">

<style>
body{
display:block !important;
margin:0;
background:#0f172a;
color:#e2e8f0;
}

.container{
max-width:1000px;
margin:auto;
padding:40px 20px;
animation:fadeIn 0.7s ease-in-out;
}

.header{
text-align:center;
margin-bottom:40px;
}

.header h1{
font-size:32px;
background:linear-gradient(to right,#38bdf8,#22c55e);
-webkit-background-clip:text;
color:transparent;
}

.card{
background:#1e293b;
padding:25px;
border-radius:15px;
margin-bottom:25px;
box-shadow:0 10px 25px rgba(0,0,0,0.4);
}

input,select,textarea{
width:100%;
padding:12px;
margin-bottom:15px;
border-radius:8px;
border:none;
background:#0f172a;
color:white;
}

textarea{
height:100px;
}

.btn-submit{
background:#22c55e;
color:white;
padding:12px;
width:100%;
border:none;
border-radius:10px;
font-weight:600;
cursor:pointer;
transition:0.3s;
}

.btn-submit:hover{
transform:scale(1.05);
box-shadow:0 0 20px #22c55e;
}

.back-btn{
background:#334155;
color:white;
padding:8px 15px;
border-radius:8px;
text-decoration:none;
display:inline-block;
margin-bottom:20px;
}

.badge{
padding:5px 12px;
border-radius:20px;
font-size:12px;
font-weight:600;
color:white;
}

.menunggu{background:#ef4444;}
.diproses{background:#f59e0b;}
.selesai{background:#22c55e;}

table{
width:100%;
border-collapse:collapse;
}

th,td{
padding:10px;
border-bottom:1px solid #334155;
}

.card h3{
margin-bottom:30px;
padding-bottom:10px;
border-bottom:1px solid #334155;
}

.pengumuman-item{
margin-top:15px;
}

</style>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>
<a href="index.php" class="back-floating">⬅ Kembali</a>
<div class="container">



<div class="header">
<h1>Portal Mahasiswa</h1>
<p>Kirim dan pantau pengaduan Anda secara digital</p>
</div>

<div class="card">
<h3>Kirim Pengaduan</h3>
<form action="proses_pengaduan.php" method="POST">
<input type="text" name="nama" placeholder="Nama Lengkap" required>
<select name="kategori" required>
<option value="">Pilih Kategori</option>
<option>Akademik</option>
<option>Keuangan</option>
<option>Fasilitas</option>
<option>Lainnya</option>
</select>
<input type="text" name="judul" placeholder="Judul Pengaduan" required>
<textarea name="isi" placeholder="Isi Pengaduan..." required></textarea>
<button class="btn-submit">Kirim Pengaduan</button>
</form>
</div>

<div class="card">
<h3>📢 Pengumuman Kampus</h3>

<?php if(count($pengumuman) == 0): ?>
<p style="opacity:0.6;">Belum ada pengumuman.</p>
<?php endif; ?>

<?php foreach($pengumuman as $p): ?>
<div class="pengumuman-item">
<h4><?= htmlspecialchars($p['judul']) ?></h4>
<p><?= htmlspecialchars($p['isi']) ?></p>
<small><?= date('d M Y', strtotime($p['tanggal'])) ?></small>
</div>
<?php endforeach; ?>

</div>

<div class="card">
<h3>Perkembangan Pengaduan Mahasiswa</h3>

<table>
<tr>
<th>Kategori</th>
<th>Judul</th>
<th>Status</th>
<th>Tanggal</th>
</tr>

<?php foreach($daftar as $d): ?>
<tr>
<td><?= htmlspecialchars($d['kategori']) ?></td>
<td><?= htmlspecialchars($d['judul']) ?></td>
<td>
<span class="badge <?= strtolower($d['status']) ?>">
<?= $d['status'] ?>
</span>
</td>
<td><?= date('d M Y', strtotime($d['tanggal'])) ?></td>
</tr>
<?php endforeach; ?>

</table>

</div>

</div>

<?php if(isset($_GET['success'])): ?>
<script>
Swal.fire({
icon: 'success',
title: 'Berhasil!',
text: 'Pengaduan berhasil dikirim 🎉',
background: '#1e293b',
color: '#e2e8f0',
confirmButtonColor: '#22c55e',
showConfirmButton: false,
timer: 2000
})
</script>
<?php endif; ?>

<script>
fetch("http://localhost/pengaduan_app/api/read.php",{
headers:{
Authorization:"Bearer "+localStorage.token
}
})
.then(res=>res.json())
.then(data=>console.log(data))
</script>

</body>
</html>