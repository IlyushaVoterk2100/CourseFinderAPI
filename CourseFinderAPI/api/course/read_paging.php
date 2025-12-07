<?php 

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

include_once "../config/database.php";
include_once "../config/coreForCourses.php";
include_once "../shared/utilities.php";
include_once "../objects/course.php";

$utilities = new Utilities();

$database = new Database();
$db = $database->getConnection();
$course = new Course($db);

$stmt = $course->read_paging($from_record_num, $records_per_page);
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

    $total_rows = $course->count();
    $page_url = "{$home_url}course/read_paging.php?";
    $paging = $utilities->getPaging($page, $total_rows, $records_per_page, $page_url);
    $courses["paging"] = $paging;

    http_response_code(200);
    echo json_encode($courses, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
}
else {
    http_response_code(404);
    echo json_encode(array("message" => "Курсы не найдены"), JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
}



?>