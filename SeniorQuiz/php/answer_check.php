<?php 

session_start();

// if (!isset($_SESSION['user'])) {
//     echo "auth_error"; // Просто отправляем JS-у кодовое слово
//     exit();
// }


$answerId = $_POST['answer_id'];

//$userId = $_SESSION['user']['userId'];

require_once '../database/dbconnect.php';

//эх.. не доделано
//$trueCorrect = "SELECT is_correct FROM a"

$checkSql = "SELECT is_correct FROM answers WHERE id = ?";
$stmt = $conn->prepare($checkSql);
$stmt->execute([$answerId]);
$isCorrect = $stmt->fetchColumn(); //fetchColumn.. т.к. не смотря на запрос 1 столбца, всё равно приходит ассоц. массив

if ($isCorrect == 1)
{
echo "correct";
}
if ($isCorrect == 0)
{
echo "incorrect";
}
exit();
