<?php
include_once "../config/Database.php";

$headers = getallheaders();

if(!isset($headers['Authorization'])){
    http_response_code(401);
    echo json_encode(["message"=>"Token tidak ada"]);
    exit;
}

$token = str_replace("Bearer ","",$headers['Authorization']);

$db = (new Database())->getConnection();

$stmt = $db->prepare("SELECT * FROM admin WHERE token=?");
$stmt->execute([$token]);

if($stmt->rowCount()==0){
    http_response_code(401);
    echo json_encode(["message"=>"Token tidak valid"]);
    exit;
}
?>