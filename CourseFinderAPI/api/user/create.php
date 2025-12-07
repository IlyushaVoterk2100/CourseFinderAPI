<?php

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Author-ization, X-Requested-With");

include_once "../config/database.php";
include_once "../objects/user.php";

$database = new Database();
$db = $database->getConnection();
$user = new User($db);

$data = json_decode(file_get_contents("php://input"));
if (!empty($data->surname) && !empty($data->name) && !empty($data->lastname) && !empty($data->email) && !empty($data->password) && !empty($data->role)) {
    $user->name = $data->name;
    $user->surname = $data->surname;
    $user->lastname = $data->lastname;
    $user->email = $data->email;
    $user->password = $data->password;
    $user->role = $data->role;
    if ($user->create()) {
        http_response_code(201);
        echo json_encode(array("message" => "Пользователь успешно создан!"), JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    }
    else {
        http_response_code(503);
        echo json_encode(array("message" => "Невозможно создать пользователя"), JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    }
}
else {
    http_response_code(400);
    echo json_encode(array("message" => "Невозможно создать , пользователя данные не полные"), JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
}

?>