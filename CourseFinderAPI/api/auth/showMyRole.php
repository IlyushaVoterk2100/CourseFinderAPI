<?php

session_start();

if (isset($_SESSION['role'])) {
    $my_role = $_SESSION['role'];
} 
else {
    http_response_code(401);
    echo json_encode(["message" => "Требуется пройти аутентификацию"], JSON_UNESCAPED_UNICODE);
    exit;
}

?>
