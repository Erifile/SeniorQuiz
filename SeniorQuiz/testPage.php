<?php session_start();
// берет id прямо из массива $_GET (всё, что в адрс строке после ?. но также может быть и = и т.д.)
// id это появилось в $_GET из-за ссылки в catalog.php
$testId = $_GET['id'];


require_once 'database/dbconnect.php';

// сам тест + вопросы к нему
//$test = $conn->prepare("SELECT * FROM tests, questions.*  JOIN questions on tests.id = questions.test_id");


//сам тест
$test = $conn->prepare("SELECT * FROM tests WHERE id = ?");
$test->execute([$testId]);
$test = $test->fetch();
//вопросы
$questions = $conn->prepare("SELECT * FROM questions WHERE test_id = ?");
$questions->execute([$testId]);
$questions = $questions->fetchAll();
//ответы
$stmt = $conn->prepare("SELECT * FROM answers WHERE question_id IN (SELECT id FROM questions WHERE test_id = ?)");
$stmt->execute([$testId]);
$allAnswers = $stmt->fetchAll(PDO::FETCH_ASSOC);
//группируем ответы по id вопроса (question_id в 1-х []) для удобства:
//$ans - вся строка из answers, записываемая внутрь 2-х [].
$answersByQuestion = [];
foreach ($allAnswers as $ans) {
    $answersByQuestion[$ans['question_id']][] = $ans;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SeniorQuiz | <?php echo $test['title']; ?></title>
    <link rel="stylesheet" href="css/testPage.css">
    <link rel="stylesheet" href="css/burgerMenu.css">
    <link rel="stylesheet" href="css/themes.css">
    <script src="js/theme-switcher.js" defer></script>
    <script src="js/answer_check.js" defer></script>
</head>
<body>

    <header>
    <div class="logo"><h1>SeniorQuiz | <?php echo $test['title'];?></h1></div>
    <div class="hamburger-menu">
                    <input id="menu__toggle" type="checkbox" />
                    <label class="menu__btn" for="menu__toggle">
                        <span></span>
                    </label>
                    <ul class="menu__box">
                        <li><a class="menu__item" href="index.php">Главная</a></li>
                        <?php if (!isset($_SESSION['user'])){ ?>
                        <li><a class="menu__item" href="registerPage.php">Регистрация</a></li>
                        <li><a class="menu__item" href="loginPage.php">Войти</a></li>
                        <?php }; ?>
                        <?php if (isset($_SESSION['user'])){ ?>
                        <li><a class="menu__item" href="personalPage.php">Личный кабинет</a></li>
                        <li><a class="menu__item" href="php/logOut.php">Выйти из аккаунта</a></li>        
                        <?php }; ?>
                        <?php if (isset($_SESSION['user']) && ($_SESSION['user']['userRole'] == 'admin')){ ?>
                        <li><a class="menu__item" href="adminPanel.php">Админ-панель</a></li>        
                        <?php }; ?>
                
                        <li class="theme-switch-item">
                            <span class="menu__item_theme-label">
                                <i class="fas fa-moon"></i> Тёмная тема
                            </span>
                            <label class="theme-switch">
                                <input type="checkbox" id="themeToggle">
                                <span class="slider round"></span>
                            </label>
                        </li>
                    </ul>
                </div>
</header>






    <main>
        <div class="questions">
            <?php foreach ($questions as $q): ?>

            <div class="questionCard">

                <div class="question">
                    <h3><?php echo $q['question'];?></h3> <!-- назв. столбца - question -->
                </div>

                <div class="answers">
                    <?php foreach ($answersByQuestion[$q['id']] as $ans): ?>
                    <div class="answerCard">

                    <button class="answer-btn" data-id="<?php echo $ans['id'];?>">
                        <div class="radioCircle"></div>
                        <h4><?php echo $ans['answer'];?>
                    </button>

                    <div class="explanation">
                    <h5><?php echo $ans['explanation'];?></h5>

                </div>
                    
            </div> 

            <?php endforeach;?>
            <button class="nextQBtn">Вперёд</button>
            
                </div>
            </div>
           <?php endforeach;?>

        </div>
        

        <div class="results">
            
        </div>
    </main>
</body>
</html>