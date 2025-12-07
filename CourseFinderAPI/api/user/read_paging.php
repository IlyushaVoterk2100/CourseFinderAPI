<?php 

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

include_once "../config/database.php";
include_once "../config/coreForUsers.php";
include_once "../shared/utilities.php";
include_once "../objects/course.php";
include_once "../auth/showMyRole.php";

if ($my_role < 3) {
    http_response_code(403);
    echo json_encode(array("message" => "Доступ запрещен"), JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit();
}
$utilities = new Utilities();

$database = new Database();
$db = $database->getConnection();
$user = new User($db);

$stmt = $user->read_paging($from_record_num, $records_per_page);
$num = $stmt->rowCount();
if ($num > 0) {
    $users = array();
    $users["users"] = array();
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        extract($row);
        $user_item = array(
            "id" => $user_id,
            "surname" => $surname,
            "name" => $name,
            "lastname" => $lastname,
            "email" => $email,
            "role" => $role
        );
        array_push($users["users"], $user_item);
    }

    $total_rows = $user->count();
    $page_url = "{$home_url}user/read_paging.php?";
    $paging = $utilities->getPaging($page, $total_rows, $records_per_page, $page_url);
    $users["paging"] = $paging;

    http_response_code(200);
    echo json_encode($courses, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
}
else {
    http_response_code(404);
    echo json_encode(array("message" => "Пользователи не найдены"), JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
}



?>