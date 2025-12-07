<?php

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: access");
header("Access-Control-Allow-Methods: GET");
header("Access-Control-Allow-Credentials: true");
header("Content-Type: application/json");

include_once "../config/database.php";
include_once "../objects/course.php";

$database = new Database();
$db = $database->getConnection();
$course = new Course($db);

$course->id = isset($_GET["id"]) ? $_GET["id"] : die();
$course->read_one();

if ($course->name != null) {
    $courses = array(
        "id" => $course->id,
        "name" => $course->name,
        "discr" => $course->discr,
        "fulldiscr" => $course->fulldiscr,
        "preview" => $course->preview,
        "author" => $course->author,
        "users" => $course->users
    );
    http_response_code(200);
    echo json_encode($courses, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
} 
else {
    http_response_code(404);
    echo json_encode(array("message" => "Курс не найден"), JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
}
?>