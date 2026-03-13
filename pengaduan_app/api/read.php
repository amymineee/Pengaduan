<?php

header("Content-Type: application/json");
include_once "auth.php";
include_once "../config/Database.php";
include_once "../models/Pengaduan.php";

$database = new Database();
$db = $database->getConnection();

$pengaduan = new Pengaduan($db);

$stmt = $pengaduan->read();

$data = [];

while($row = $stmt->fetch(PDO::FETCH_ASSOC)){

    $item = [
        "id"=>$row['id'],
        "nama"=>$row['nama'],
        "kategori"=>$row['kategori'],
        "judul"=>$row['judul'],
        "isi"=>$row['isi'],
        "status"=>$row['status'],
        "tanggal"=>$row['tanggal']
    ];

    array_push($data,$item);
}

echo json_encode($data);

?>