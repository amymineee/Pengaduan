<?php

header("Content-Type: application/json");
include_once "auth.php";
include_once "../config/Database.php";
include_once "../models/Pengaduan.php";

$database = new Database();
$db = $database->getConnection();

$pengaduan = new Pengaduan($db);

$data = json_decode(file_get_contents("php://input"));

$pengaduan->id = $data->id;
$pengaduan->nama = $data->nama;
$pengaduan->kategori = $data->kategori;
$pengaduan->judul = $data->judul;
$pengaduan->isi = $data->isi;
$pengaduan->status = $data->status;

$query = "UPDATE pengaduan 
          SET nama=?, kategori=?, judul=?, isi=?, status=? 
          WHERE id=?";

$stmt = $db->prepare($query);

if($stmt->execute([
    $pengaduan->nama,
    $pengaduan->kategori,
    $pengaduan->judul,
    $pengaduan->isi,
    $pengaduan->status,
    $pengaduan->id
])){
    echo json_encode(["message"=>"Data berhasil diupdate"]);
}else{
    echo json_encode(["message"=>"Gagal update"]);
}

?>