<?php 

session_start();

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: access");
header("Access-Control-Allow-Methods: GET");
header("Access-Control-Allow-Credentials: true");
header("Content-Type: application/json");

include_once "../config/database.php";
include_once "../objects/user.php";

$database = new Database();
$db = $database->getConnection();
$user = new User($db);

$data = json_decode(file_get_contents("php://input"));

if (!empty($data->email) && !empty($data->password)) {
    $user->email = $data->email;
    $user->password = $data->password;

    if ($user->check_password()) {
        $_SESSION['role'] = $user->role;
        echo json_encode(array("message" => "Аутентификация пройдена"), JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    }
    else {
        http_response_code(401);
        echo json_encode(array("message" => "Неверное имя пользователя или пароль"), JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    }
}
else {
    http_response_code(400);
    echo json_encode(array("message" => "Недостаточно данных для аутентификации"), JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
}
?>