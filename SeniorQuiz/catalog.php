<?php
session_start();

require_once 'database/dbconnect.php';



// запрос с таблицами favourites, users_score.
if (isset($_SESSION['user']))
    {

    $currentUserId = $_SESSION['user']['userId'];

    $stmtTests = "SELECT tests.*, favourites.test_id as favourite_id, categories.title as category_title, users_score.score FROM tests 
        LEFT JOIN favourites ON tests.id = favourites.test_id AND favourites.user_id = ?
        JOIN categories ON tests.category_id = categories.id
        LEFT JOIN users_score ON tests.id = users_score.test_id AND users_score.user_id = ?";
     $tests = $conn->prepare($stmtTests);
     $tests->execute([$currentUserId, $currentUserId]);
    }


// запрос без таблиц favourites, users_score
if (!isset($_SESSION['user']))
    {
       $stmtTests = "SELECT tests.*, categories.title as category_title FROM tests 
        JOIN categories ON tests.category_id = categories.id";
        $tests = $conn->prepare($stmtTests); 
        $tests->execute([]);
    }
// tests.* - всё из tests. AS category_title - уточнение для назв. категории из таблицы categories, чтобы одинаковые столбцы title не путали друг друга.

$allTests = $tests->fetchAll(PDO::FETCH_ASSOC);
//преобр в строки. обратиться, например, к 1 айди: $tests[0]['id'];

// отдельный запрос для категорий. заменен на JOIN выше.

// $categories = $conn->prepare("SELECT * FROM categories");
// $categories->execute([]);
// $allCategories = $categories->fetchAll(PDO::FETCH_ASSOC);
//преобр в строки. обратиться, например, к 1 айди: $categories[0]['id'];


//Запрос к лайкнутым тестам пользователя
if(isset($_SESSION['user']))
    {
        $currentUserId = $_SESSION['user']['userId'];
                
        $stmtFavourites = "SELECT test_id FROM favourites WHERE user_id = $currentUserId";
        $stmtFavourites = $conn -> query($stmtFavourites);
        $favouritesArray = $stmtFavourites -> fetchAll(); // возвращает двумерный массив

        $favouriteTests = array_column($favouritesArray, 'test_id'); // возвращает только id
    }




?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SeniorQuiz | Каталог</title>
    <link rel="stylesheet" href="css/catalog.css">
    <link rel="stylesheet" href="css/burgerMenu.css">
    <link rel="stylesheet" href="css/themes.css">
    <script src="js/theme-switcher.js" defer></script>
    <script src="js/likes.js" defer></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>

<header>
    <div class="logo"><h1>SeniorQuiz | Каталог</h1></div>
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
    <section class="AllTests">
        <?php if (count($allTests) > 0): ?>
            <?php foreach ($allTests as $test): ?>
                <div class="TestCard">
                    <h3><?= htmlspecialchars($test['title']) ?></h3>
                    <div class="description"><?= nl2br(htmlspecialchars($test['description'])) ?></div>
                    <div class="test-meta">
                        <span><i class="fas fa-question-circle"></i> <?= (int)$test['questionsCount'] ?> вопросов</span>

                        <!-- обращение к $test['category_title']. category_title - название для столбца title из categories в JOIN-запросе -->
                        <span><i class="fas fa-tag"></i> <?= htmlspecialchars($test['category_title']) ?? 'Без категории' ?></span>
                        <?php if (isset($_SESSION['user'])): ?>
                            <span><i class="fa-solid fa-circle-check"> Лучш. результат: <?= $test['score'] ?? ' -' ?></i></span>
                        <?php endif; ?>
                    </div>
                    <div class="TestBtns">
                    <a href="testPage.php?id=<?= $test['id'] ?>" class="start-btn" title="Начать прохождение теста">
                        <i class="fas fa-play"></i> Начать тест
                    </a>


                    <!-- Кнопка лайка. Проверка: установлен ли массив с лайкнутыми играми, и находится ли игра в списке если он есть -->
                    <?php 
                    $likeClass = (isset($favouriteTests) && in_array($test['id'], $favouriteTests)) ? 'heartSolid' : 'heartRegular'; 
                    $likeData = (isset($favouriteTests) && in_array($test['id'], $favouriteTests)) ? 'true' : 'false';
                    ?>
                    <button class="favourite heart <?php echo $likeClass; ?>" data-id="<?php echo $test['id'];?>" 
                    data-like="<?php echo $likeData ?>" title="Добавить тест в избранное">
                    </button>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="no-tests">
                <i class="fas fa-folder-open" style="font-size: 48px; margin-bottom: 20px; opacity: 0.5;"></i>
                <p>😕 Пока нет доступных тестов</p>
                <p style="font-size: 0.9rem; margin-top: 10px;">Загляните позже — мы постоянно добавляем новые!</p>
            </div>
        <?php endif; ?>
    </section>
</main>



        <footer>
    <div class="footer-content">
        <div class="footer-brand">
            <h3>SeniorQuiz</h3>
            <p>Испытаем ваши навыки</p>
        </div>
        <div class="footer-links">
            <a href="TestPage.html">Тесты</a>
            <?php if (isset($_SESSION['user'])){ ?>
            <a href="personalPage.php">Личный кабинет</a>
        <?php }; ?>
        </div>
        <div class="footer-contacts">
            <p>📧 SeniorQuiz@gmail.com</p>
            <p>📞 +7 (676) 767-76-76</p>
        </div>
    </div>
    <div class="footer-bottom">
        <p>&copy; 2025 SeniorQuiz. Все права защищены.</p>
    </div>
</footer>
</body>
</html>