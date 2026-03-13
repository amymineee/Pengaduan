<!DOCTYPE html>
<html>
<head>
<title>Smart Campus Complaint</title>
<link rel="stylesheet" href="assets/style.css">

<style>

/* OVERRIDE STYLE ADMIN */
body{
display:block !important;
margin:0;
}

/* LANDING FULL CENTER */
.landing{
height:100vh;
width:100%;
display:flex;
justify-content:center;
align-items:center;
flex-direction:column;
text-align:center;
background:linear-gradient(135deg,#0f172a,#1e293b);
}

/* LOGO */
.landing img{
width:130px;
margin-bottom:20px;
animation:float 3s ease-in-out infinite;
}

/* TITLE */
.landing h1{
font-size:42px;
margin-bottom:10px;
background:linear-gradient(to right,#38bdf8,#22c55e);
-webkit-background-clip:text;
color:transparent;
}

/* SUBTITLE */
.landing p{
margin-bottom:40px;
color:#cbd5e1;
font-size:16px;
}

/* ROLE BUTTON */
.role-container{
display:flex;
gap:25px;
justify-content:center;
}

.role-btn{
padding:15px 35px;
font-size:16px;
border-radius:12px;
font-weight:600;
cursor:pointer;
border:none;
transition:0.3s;
}

.role-mahasiswa{
background:#22c55e;
color:white;
}

.role-mahasiswa:hover{
transform:scale(1.1);
box-shadow:0 0 25px #22c55e;
}

.role-admin{
background:#3b82f6;
color:white;
}

.role-admin:hover{
transform:scale(1.1);
box-shadow:0 0 25px #3b82f6;
}

/* ANIMASI */
@keyframes float{
0%{transform:translateY(0);}
50%{transform:translateY(-10px);}
100%{transform:translateY(0);}
}

</style>

</head>

<!-- LOADING SCREEN -->
<div id="loadingScreen">
<div class="loader-card">
<div class="spinner"></div>
<p>Menyiapkan Portal Mahasiswa...</p>
</div>
</div>

<script>
function goMahasiswa(){
document.getElementById("loadingScreen").style.display="flex";
setTimeout(function(){
window.location.href="mahasiswa.php";
},2000);
}
</script>

<body>

<div class="landing">

<img src="https://cdn-icons-png.flaticon.com/512/3135/3135755.png">

<h1>Smart Campus Complaint</h1>
<p>Platform Pengaduan Digital Mahasiswa & Admin Kampus</p>

<div class="role-container">
<a href="#" onclick="goMahasiswa()">
<button class="role-btn role-mahasiswa">Masuk sebagai Mahasiswa</button>
</a>

<a href="admin/login.php">
<button class="role-btn role-admin">Masuk sebagai Admin</button>
</a>
</div>

</div>

</body>
</html>