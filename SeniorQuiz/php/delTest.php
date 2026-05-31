<?php

session_start();

require_once '../database/dbconnect.php';

// Защита от перехода к этому обработчику через Адрс. строку
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit();
}
// name СЕЛЕКТА, но хранит значение value из выбранной ОПЦИИ 
$test = $_POST['delTest'];

//стоит On delete CASCADE. при запросе удалятся и все другие внешние ключи:
//вопросы, ответы и т.д.
$stmt = $conn->prepare("DELETE FROM tests WHERE title = ?");
$stmt->execute([$test]);

$_SESSION['adminMessage'] = "Тест ".$test." удалён.";
header("Location:../adminPanel.php");
exit();
