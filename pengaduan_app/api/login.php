<?php
header("Content-Type: application/json");
include_once "../config/Database.php";

$data = json_decode(file_get_contents("php://input"));

if(!empty($data->username) && !empty($data->password)){

    $db = (new Database())->getConnection();

    $query = "SELECT * FROM admin WHERE username=? AND password=?";
    $stmt = $db->prepare($query);
    $stmt->execute([$data->username,$data->password]);

    if($stmt->rowCount()>0){

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        $token = bin2hex(random_bytes(16));

        $update = $db->prepare("UPDATE admin SET token=? WHERE id=?");
        $update->execute([$token,$user['id']]);

        echo json_encode([
            "message"=>"login berhasil",
            "token"=>$token
        ]);

    }else{
        http_response_code(401);
        echo json_encode(["message"=>"login gagal"]);
    }

}else{
    echo json_encode(["message"=>"data tidak lengkap"]);
}
?>