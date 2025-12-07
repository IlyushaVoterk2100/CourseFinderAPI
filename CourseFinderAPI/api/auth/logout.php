<?php
session_start();
session_unset(); 
session_destroy(); 
echo json_encode(array("message" => "Выход прошел успешно"), JSON_UNESCAPED_UNICODE);
?>
