<?php
session_start();

require_once 'database/dbconnect.php';

$tests = $conn->prepare("SELECT * FROM tests JOIN categories ON categories.category_id = id");
$tests->execute([]);
$allTests = $tests->fetchAll(PDO::FETCH_ASSOC);
//преобр в строки. обратиться, например, к 1 айди: $tests[0]['id'];

$categories = $conn->prepare("SELECT * FROM categories");
$categories->execute([]);
$allCategories = $categories->fetchAll(PDO::FETCH_ASSOC);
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
    <title>Каталог тестов</title>
    <link rel="stylesheet" href="css/catalog2.css">
    <link rel="stylesheet" href="css/themes.css">
    <script src="js/okno.js" defer></script>
    <script src="js/theme-switcher.js" defer></script>
    <script src="js/likes.js" defer></script>

</head>
<body>
        <header>
    <h2>Каталог тестов</h2>
    <div class="logo"><h1>SeniorQuiz</h1></div>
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

<div class="overlay"></div> <!-- затемнение для всплывающих сообщений с играми -->



    <main class="catalog">
        <div class="searchFilters">
            <input type="text" id="searchGame" placeholder="Поиск по названию..">
            <!--value - просто данные, к которым можно ссылаться через data-название.-->
            <!--Фильтр по жанрам-->
            <form action="catalog.php" method="GET">
            <p>Поиск по жанру<select name="genre" id="filterGenre" onchange="this.form.submit()"></p>              
                <option value="all">Все игры</option>
                <?php foreach ($allCategories as $category):?>

                <option value=<?php echo $category['title'];?> 
                    <?php if ($selectedGenre == $category['title']) echo 'selected'; ?>>
                    <?php echo $category['title'];?>
                </option>
                <!--value кириллицей (название жанр из БД) -->
                <?php endforeach;?>
            </select>
            </form>
      </div>
        <div class="games">
<!--Вывод карточек игр-->
        <?php foreach ($allTests as $test):?>
            <div class="gameCard">
                <div class="showPopup game-item" data-genre="logic" data-id="<?php echo $test['id']; ?>">             
                    <img class="game-img" src="media/IThand.png" alt="">                                                              
                </div>
            </div>
 

<!-- Всплывающее окно для каждой игры-->
  <div class="popup" id="popup-id-<?php echo $test['id']; ?>">
    <div class="text">                                      
        <h3 class="gameTitle"><?php echo $test['title'];?></h3>                                    
        <p class="description"><?php echo $test['description'];?></p>  
        <p class="genre"><?php echo $test['category_id'];?></p>
        <button class="playBtn">
            <a href="<?php echo "index.php" ?>">Играть</a>
        </button>
        <button class="favourite" data-id="<?php echo $test['id'];?>" 
        data-like="<?php echo (isset($favouriteTests) && in_array($game['id'], $favouriteTests)) ? 'true' : 'false'; ?>"> <!-- проверка: установлен ли массив с лайкнутыми играми, и находится ли игра в списке если он есть -->
        <?php echo (isset($favouriteTests) && in_array($test['id'], $favouriteTests)) ? '❤︎' : '♡'; ?>
    </button>
        <button class="closeBtn" data-id="<?php echo $test['id'];?>">Закрыть</button>
  </div>
</div>

<?php endforeach; ?>  



</div>




</main>
<footer></footer>
</body>
</html>