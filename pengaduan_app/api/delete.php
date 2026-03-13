<?php

header("Content-Type: application/json");
include_once "auth.php";
include_once "../config/Database.php";

$database = new Database();
$db = $database->getConnection();

$data = json_decode(file_get_contents("php://input"));

$query = "DELETE FROM pengaduan WHERE id=?";

$stmt = $db->prepare($query);

if($stmt->execute([$data->id])){
    echo json_encode(["message"=>"Data berhasil dihapus"]);
}else{
    echo json_encode(["message"=>"Gagal menghapus"]);
}

?>