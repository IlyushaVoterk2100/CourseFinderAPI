<?php

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Author-ization, X-Requested-With");
include_once "../config/database.php";
include_once "../objects/user.php";
include_once "../auth/showMyRole.php";

if ($my_role < 3) {
    http_response_code(403);
    echo json_encode(array("message" => "Доступ запрещен"), JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit();
}
$database = new Database();
$db = $database->getConnection();
$user = new User($db);

$data = json_decode(file_get_contents("php://input"));

$user->id = $data->id;
if ($user->delete()) {
    http_response_code(200);
    echo json_encode(array("message" => "Пользователь успешно удалён"), JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
}
else {
    http_response_code(503);
    echo json_encode(array("message" => "Не удалось удалить пользователя"), JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
}

?>