<?php
session_start();

// if (!isset($_SESSION['user'])) {
//     echo json_encode(['title' => 'Ошибка', 'message' => 'Сессия истекла']);
//     exit();
// }

require_once '../database/dbconnect.php';

// Принимаем данные от FormData
$testId = (int)$_POST['test_id'];
$score = (int)$_POST['score'];

// Запрос ищет строку в таблице test_results, куда попадает  score
$resultSql = "SELECT title, message 
        FROM results 
        WHERE test_id = ? 
        AND ? BETWEEN min_score AND max_score";

$resultStmt = $conn->prepare($resultSql);
$resultStmt->execute([$testId, $score]);
$result = $resultStmt->fetch(PDO::FETCH_ASSOC);

if (isset($_SESSION['user']))
        {
                $userId = $_SESSION['user']['userId'];
                $checkResult = "SELECT score FROM users_score WHERE user_id = ? AND test_id = ?";
                $checkResult = $conn->prepare($checkResult);
                $checkResult->execute([$userId, $testId]);
                $checkResult = $checkResult->fetchColumn();
                //замена предыдущего результата на новый, если последний лучше
                if ($checkResult !== false && (int)$checkResult < $score)
                {   
                        $updateSql = $conn->prepare("UPDATE users_score SET score = ? WHERE test_id = ? AND user_id = ?");
                        $updateSql->execute([$score, $testId, $userId]);    
                }
                //создание нового результата, если до этого не было
                else if ($checkResult == false)
                        {
                        $saveSql = $conn->prepare("INSERT INTO users_score (user_id, test_id, score) 
                        VALUES (?, ?, ?)");
                        $saveSql->execute([$userId, $testId, $score]);
                        }
        }


// Устанавливаем заголовок JSON и отдаем ответ скрипту JS
header('Content-Type: application/json; charset=utf-8');
echo json_encode($result);
exit();