<?php
session_start();
if(!isset($_SESSION['admin'])){
header("Location: login.php");
exit;
}

require '../config/connection.php';

$data = $pdo->query("SELECT * FROM pengaduan ORDER BY id DESC")->fetchAll();

$menunggu = $pdo->query("SELECT COUNT(*) FROM pengaduan WHERE status='Menunggu'")->fetchColumn();
$diproses = $pdo->query("SELECT COUNT(*) FROM pengaduan WHERE status='Diproses'")->fetchColumn();
$selesai  = $pdo->query("SELECT COUNT(*) FROM pengaduan WHERE status='Selesai'")->fetchColumn();
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard Admin</title>
<link rel="stylesheet" href="../assets/style.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="../assets/script.js"></script>
</head>

<body>

<div class="sidebar">
<h2>School</h2>
<a href="dashboard.php">Dashboard</a>
<a href="tambah.php">Kelola Pengumuman</a>
<a href="logout.php">Logout</a>
</div>

<div class="main">

<div class="topbar">
<h1>Dashboard Pengaduan</h1>
</div>

<a href="../index.php" class="btn btn-back">⬅ Kembali ke Beranda</a>

<div class="stat-grid">

<div class="stat-card">
<h3 id="stat1">0</h3>
<p>Menunggu</p>
</div>

<div class="stat-card">
<h3 id="stat2">0</h3>
<p>Diproses</p>
</div>

<div class="stat-card">
<h3 id="stat3">0</h3>
<p>Selesai</p>
</div>

</div>

<script>
animateValue("stat1",0,<?= $menunggu ?>,800);
animateValue("stat2",0,<?= $diproses ?>,800);
animateValue("stat3",0,<?= $selesai ?>,800);
</script>

<div class="card">
<h3>Grafik Statistik</h3>
<canvas id="chart"></canvas>
</div>

<script>
new Chart(document.getElementById('chart'),{
type:'bar',
data:{
labels:['Menunggu','Diproses','Selesai'],
datasets:[{
data:[<?= $menunggu ?>,<?= $diproses ?>,<?= $selesai ?>],
backgroundColor:['#ef4444','#f59e0b','#22c55e']
}]
},
options:{
plugins:{legend:{display:false}}
}
});
</script>

<div class="card">
<h3>Manajemen Pengaduan</h3>

<table>
<tr>
<th>Nama</th>
<th>Kategori</th>
<th>Judul</th>
<th>Status</th>
<th>Aksi</th>
</tr>

<?php foreach($data as $row): ?>
<tr>
<td><?= htmlspecialchars($row['nama']) ?></td>
<td><?= htmlspecialchars($row['kategori']) ?></td>
<td><?= htmlspecialchars($row['judul']) ?></td>
<td>
<span class="badge <?= strtolower($row['status']) ?>">
<?= $row['status'] ?>
</span>
</td>
<td>
<a href="update.php?id=<?= $row['id'] ?>&status=Diproses" class="btn btn-blue">Proses</a>
<a href="update.php?id=<?= $row['id'] ?>&status=Selesai" class="btn btn-yellow">Selesai</a>
<a href="hapus.php?id=<?= $row['id'] ?>" class="btn btn-red" onclick="return confirm('Yakin hapus?')">Hapus</a>
</td>
</tr>
<?php endforeach; ?>

</table>

</div>

</div>
</body>
</html>