<?php

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: access");
header("Access-Control-Allow-Methods: GET");
header("Access-Control-Allow-Credentials: true");
header("Content-Type: application/json");

include_once "../config/database.php";
include_once "../objects/user.php";
include_once "../auth/showMyRole.php";

if ($my_role < 1) {
    http_response_code(403);
    echo json_encode(array("message" => "Доступ запрещен"), JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit();
}
$database = new Database();
$db = $database->getConnection();
$user = new User($db);

$user->id = isset($_GET["id"]) ? $_GET["id"] : die();
$user->read_one();

if ($user->name != null) {
    $users = array(
        "id" => $user->id,
        "surname" => $user->surname,
        "name" => $user->name,
        "lastname" => $user->lastname,
        "email" => $user->email,
        "role" => $user->role
    );
    http_response_code(200);
    echo json_encode($users, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
} 
else {
    http_response_code(404);
    echo json_encode(array("message" => "Пользователь не найден"), JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
}
?>