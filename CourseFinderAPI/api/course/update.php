<?php

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Author-ization, X-Requested-With");

include_once "../config/database.php";
include_once "../objects/course.php";
include_once "../auth/showMyRole.php";

if ($my_role = 2) {
    http_response_code(403);
    echo json_encode(array("message" => "Доступ запрещен"), JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit();
}
$database = new Database();
$db = $database->getConnection();
$course = new Course($db);

$data = json_decode(file_get_contents("php://input"));
$course->id = $data->id;
$course->name = $data->name;
$course->discr = $data->discr;
$course->fulldiscr = $data->fulldiscr;
$course->author = $data->author;
$course->preview = empty($data->preview) ? null : $data->preview;

if ($course->update()) {
    http_response_code(200);
    echo json_encode(array("message" => "Курс был обновлен"), JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
}
else {
    http_response_code(503);
    echo json_encode(array("message" => "Невозможно обновить курс"), JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
}

?>