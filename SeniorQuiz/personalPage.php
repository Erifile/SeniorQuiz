<?php 
session_start();


require_once 'database/dbconnect.php';

// unnecessary poidei.. nu, ladno
if(isset($_SESSION['user']))
    {
        $currentUserId = $_SESSION['user']['userId'];
                
        // запрос к тестам: лайкнутые + left join по score: то есть выводить, даже если score нет.
        // также, users_score связывать требуется и по favourites, и по tests.. чтобы избежать конкретно указать,
        // какой test имеет какой score
        $stmtFavourites = "SELECT tests.*, favourites.test_id as favourite_id, categories.title as category_title, users_score.score FROM tests 
        JOIN favourites ON tests.id = favourites.test_id
        JOIN categories ON tests.category_id = categories.id
        LEFT JOIN users_score ON tests.id = users_score.test_id AND users_score.user_id = ?
        AND users_score.test_id = favourites.test_id
        WHERE favourites.user_id = ?";

        $stmtFavourites = $conn -> prepare($stmtFavourites);
        $favouriteTests = $stmtFavourites->execute([$currentUserId, $currentUserId]);
        $favouriteTests = $stmtFavourites -> fetchAll(); // возвращает двумерный массив

        //количество пройденных тестов Юзером в общем
        $testsDoneStmt = "SELECT COUNT(*) FROM users_score WHERE user_id = ?";
        $testsDoneStmt = $conn->prepare($testsDoneStmt);

        $testsDoneStmt->execute([$currentUserId]);
        $testsDone = $testsDoneStmt->fetchColumn(); // fetch даже с count* всё равно возвращает массив
        
       //$favouriteTests = array_column($favouritesArray, 'test_id'); // возвращает только id

       // лучше объединить users_score в $stmtFavourites
     //запрос к результатам прохождения тестов
    //$scoresStmt = "SELECT score FROM users_score WHERE test_id = ? AND user_id = ?"
       //$scoresStmt = $conn->prepare($scoresStmt);
       //$scoresStmt->execute([$te])
    }



?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SeniorQuiz | Личный кабинет</title>
    <link rel="stylesheet" href="css/personalPage.css">
    <link rel="stylesheet" href="css/burgerMenu.css">
    <link rel="stylesheet" href="css/themes.css">
    <script src="js/avatar.js" defer></script>
    <script src="js/likes.js" defer></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="js/theme-switcher.js" defer></script>
</head>
<body>

<header>
    <div class="logo"><h1>SeniorQuiz | Личный Кабинет</h1></div>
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
                        <li><a class="menu__item" href="catalog.php">Каталог тестов</a></li>
                        <?php if (isset($_SESSION['user'])){ ?>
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
    <div class="profile-container">
            <div class="container">
        <div class="avatar" id="avatarContainer">
        </div>
        
        <button class="upload-btn" onclick="document.getElementById('avatarInput').click()">
            Выбрать фото
        </button>
        <input type="file" id="avatarInput" accept="image/jpeg, image/png, image/jpg, image/gif, image/webp">
    </div>  
        <div class="info-block">
            <div class="input-group">
                <label><i class="far fa-user"></i> Логин:</label>
                <div class="input-field">
                    <p><?php echo $_SESSION['user']['userLogin']; ?></p>
                </div>
            </div>
            
            <div class="input-group">
                <label><i class="far fa-envelope"></i> Email:</label>
                <div class="input-field">
                    <p><?php echo $_SESSION['user']['userEmail']; ?></p>
                </div>
            </div>
        </div>
    </div>
    
    <div class="action-buttons">
        
        <a href="php/logOut.php "class="btn btn-logout" id="logoutBtn"><i class="fas fa-sign-out-alt"></i> Выйти</a>
    </div>
    
    <div class="user-stats">
        <div class="stat-card">
            <span class="stat-number"><?php echo $testsDone; ?></span>
            <span class="stat-label">Пройдено тестов</span>
        </div>
    </div>

    <section class="AllTests">
        <?php if (count($favouriteTests) > 0): ?>
            <?php foreach ($favouriteTests as $test): ?>
                <div class="TestCard">
                    <h3><?= $test['title']; ?></h3>
                    <div class="description"><?= $test['description']  ?></div>
                    <div class="test-meta">
                        <span><i class="fas fa-question-circle"></i> <?= (int)$test['questionsCount'] ?> вопросов</span>

                        <!-- обращение к $test['category_title']. category_title - название для столбца title из categories в JOIN-запросе -->
                        <span><i class="fas fa-tag"></i> <?= $test['category_title'] ?? 'Без категории' ?></span>

                        <span><i class="fa-solid fa-circle-check"> Лучший результат: <?= $test['score'] ?? ' 0'?></i></span>
                    </div>
                    <div class="TestBtns">
                    <a href="testPage.php?id=<?= $test['id'] ?>" class="start-btn" title="Начать прохождение теста">
                        <i class="fas fa-play"></i> Начать тест
                    </a>

                    <!-- Кнопка лайка. По умолч включена, т.к. в ЛК -->
                    <button class="favourite heart heartSolid" data-id="<?= $test['id'];?>" 
                    data-like="true" title="Добавить тест в избранное">
                    </button>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="no-tests">
                <i class="fas fa-folder-open" style="font-size: 48px; margin-bottom: 20px; opacity: 0.5;"></i>
                <p>😕 Пока ни один тест не добавлен в избранное
                <p style="font-size: 0.9rem; margin-top: 10px;">Загляните в каталог!</p>
            </div>
        <?php endif; ?>
    </section>
</main>