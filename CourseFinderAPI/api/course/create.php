<?php

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Author-ization, X-Requested-With");

include_once "../config/database.php";
include_once "../objects/course.php";
include_once "../auth/showMyRole.php";

if ($my_role > 1) {
    http_response_code(403);
    echo json_encode(array("message" => "Доступ запрещен"), JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit();
}
$database = new Database();
$db = $database->getConnection();
$course = new Course($db);

$data = json_decode(file_get_contents("php://input"));
if (!empty($data->name) && !empty($data->discr) && !empty($data->fulldiscr) && !empty($data->author)) {
    $course->name = $data->name;
    $course->discr = $data->discr;
    $course->fulldiscr = $data->fulldiscr;
    $course->author = $data->author;
    @$course->preview = $data->preview;
    if ($course->create()) {
        http_response_code(201);
        echo json_encode(array("message" => "Курс успешно создан!"), JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    }
    else {
        http_response_code(503);
        echo json_encode(array("message" => "Невозможно создать курс"), JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    }
}
else {
    http_response_code(400);
    echo json_encode(array("message" => "Невозможно создать курс, данные не полные"), JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
}

?>