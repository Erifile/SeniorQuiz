<?php

session_start();

require_once '../database/dbconnect.php';

// Защита от перехода к этому обработчику через Адрс. строку
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit();
}


$inputs = 
[
    'title', 
    'description', 
    'questionsCount',
    'category' // name у селекта (value у option)
];

// перебор единичных значений форм из $inputs
foreach ($inputs as $input) {
    if ($_POST[$input] == "") {
        $_SESSION['adminMessage'] = 'Ошибка. Есть пустые поля формы.';
        header("Location:../adminPanel.php?stat=error");
        exit();
    }
}


$title = trim($_POST['title']);
$description = trim($_POST['description']);
$questionCount = trim($_POST['questionsCount']);
$category = trim($_POST['category']);

// нахождение id категории для подставления его в таблицу tests
$findCategory = $conn->prepare
(
"SELECT id FROM categories WHERE title = :category"
);
$findCategory->execute([':category' => $category]); // хранит PDO Statement
$findCategory = $findCategory->fetchColumn(); // хранит строку (id)

$testsStmt = $conn->prepare
(
"INSERT INTO tests (title, description, questionsCount, category_id)
VALUES (:title, :description, :questionsCount, :category_id)");
$testsStmt->execute
(
    [
        ':title' => $title,
        ':description' => $description,
        ':questionsCount' => $questionCount,
        ':category_id' => $findCategory,        
    ]);

$testId = $conn->lastInsertId(); // id отправленного запроса.



// Берем массивы из массива POST, заданные через name
$questions = $_POST['questions']; // Массив текстов вопросов (15max)
$answers = $_POST['answers'];     // Массив текстов ответов (45max)
$explanations = $_POST['explanations']; // объяснения
$testResults = $_POST['results']; // массив категорий результата ответов


//цикл вопросов
foreach ($questions as $i => $qText) {
   
    $qStmt = $conn->prepare("INSERT INTO questions (question, test_id) VALUES (?, ?)");
    $qStmt->execute([$qText, $testId]);
    $lastQId = $conn->lastInsertId();


    // 2. Вставляем 3 ответа для этого вопроса
    for ($j = 0; $j < 3; $j++) {

        // текущая кнопка прав. ответа. хранит value.
        // в пост отправились только НАЖАТЫЕ кнопки. если
        // у итератора и кнопки совпадут индексы ($j и value - будет 1)
        
        $correctAnswerIndex = $_POST['isCorrect'][$i];
        //var_dump($correctAnswerIndex);


        // сравнение радиокнопки с итератором j:
        // и у кнопки, и у итератора перебираются числа 0, 1, 2

        // строгое сравнение ===. потому что сверху бть присваивалось null на каждой 0 итерации, 
        // a null при нестрогой проверке с 0 давало TRUE
        $isCorrect = ($correctAnswerIndex == $j) ? 1 : 0;


        $aStmt = $conn->prepare("INSERT INTO answers (answer, question_id, is_correct, explanation) VALUES (?, ?, ?, ?)");
        $aStmt->execute([
            $answers[$i][$j], // у них одинаковая итерация в name
            $lastQId, 
            $isCorrect,
            $explanations[$i][$j] // у них одинаковая итерация в name
        ]);
    }
}//конец цикла вопросов

//цикл результатов
foreach ($testResults as $result) 
{
    
    $sql = "INSERT INTO results (test_id, title, message, min_score, max_score) 
    VALUES (?, ?, ?, ?, ?)";
    $rStmt = $conn->prepare($sql);

    $title = $result['title'];
    $message  = $result['message'];
    $minScore = (int)$result['min_score'];
    $maxScore = (int)$result['max_score'];

    $rStmt->execute(
        [
            $testId,
            $title,
            $message,
            $minScore,
            $maxScore
        ]);
}


$_SESSION['adminMessage'] = 'Тест '.$_POST['title'].' добавлен.';
header("Location:../adminPanel.php");
exit();



















//$questionsStmt = $conn->prepare
//(
//"INSERT INTO questions (question) VALUES (:question)"
//);
//$questionsStmt->execute
//(
//    [
//        ':question' => $question
//    ]
//);
//
//$questionId = $conn->lastInsertId(); // Возвращает ID вставленной строки
//
//
//$answersStmt->prepare
//(
//"INSERT INTO answers (answer, question_id, is_correct)
//VALUES (:answer, :question_id, :is_correct)"
//);
//$answersStmt->execute
//(
//    [
//        ':answer' => $answer,
//        ':question_id' => $questionId,
//        ':is_correct' => $isCorrect
//    ]
//);