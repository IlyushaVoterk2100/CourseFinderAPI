<?php 

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=utf-8");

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

$stmt = $user->read();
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
    http_response_code(200);
    echo json_encode($users, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
}
else {
    http_response_code(404);
    echo json_encode(array("message" => "Пользователи не найдены"), JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
}

?>