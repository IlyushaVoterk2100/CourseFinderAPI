<?php

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Author-ization, X-Requested-With");

include_once "../config/database.php";
include_once "../objects/course.php";
include_once "../auth/showMyRole.php";

if ($my_role >= 1) {
    http_response_code(403);
    echo json_encode(array("message" => "Доступ запрещен"), JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit();
}
$database = new Database();
$db = $database->getConnection();
$course = new Course($db);

$data = json_decode(file_get_contents("php://input"));

if (!empty($data->course_id) && !empty($data->user_id)) {
    $course->id = $data->course_id;
    if ($course->joining($data->user_id)) {
        http_response_code(201);
        echo json_encode(array("message" => "Пользователь успешно записан на курс!"), JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    }
    else {
        http_response_code(503);
        echo json_encode(array("message" => "Невозможно записаться на курс"), JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    }
}
else {
    http_response_code(400);
    echo json_encode(array("message" => "Невозможно записаться на курс, данные не полные"), JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
}