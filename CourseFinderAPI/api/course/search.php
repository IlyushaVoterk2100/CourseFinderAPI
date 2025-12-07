<?php

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

include_once "../config/database.php";
include_once "../objects/course.php";

$database = new Database();
$db = $database->getConnection();
$course = new Course($db);

$keywords = isset($_GET["search"]) ? $_GET["search"] : "";
$stmt = $course->search($keywords);
$num = $stmt->rowCount();
if ($num > 0) {
    $courses = array();
    $courses["courses"] = array();
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        extract($row);
        $course_item = array(
            "id" => $course_id,
            "name" => $name,
            "discr" => $discr,
            "fullDiscr" => $fulldiscr,
            "preview" => $preview,
            "author" => $author,
            "users" => $users
        );
        array_push($courses["courses"], $course_item);
    }
    http_response_code(200);
    echo json_encode($courses, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
}
else {
    http_response_code(404);
    echo json_encode(array("message" => "Курсы не найдены"), JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
}

?>