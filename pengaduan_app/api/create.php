<?php

header("Content-Type: application/json");
include_once "auth.php";

include_once "../config/Database.php";
include_once "../models/Pengaduan.php";

$database = new Database();
$db = $database->getConnection();

$pengaduan = new Pengaduan($db);

$data = json_decode(file_get_contents("php://input"));

$pengaduan->nama = $data->nama;
$pengaduan->kategori = $data->kategori;
$pengaduan->judul = $data->judul;
$pengaduan->isi = $data->isi;
$pengaduan->status = $data->status;

if($pengaduan->create()){
    echo json_encode(["message"=>"Pengaduan berhasil ditambahkan"]);
}else{
    echo json_encode(["message"=>"Gagal menambahkan"]);
}

?>