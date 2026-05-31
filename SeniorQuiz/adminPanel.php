<?php session_start(); 

require_once 'database/dbconnect.php';


$allCategories = $conn->prepare("SELECT title FROM categories");
$allCategories->execute(); // есть ли смысл в prepare запросе?..
$allCategories = $allCategories->fetchAll(PDO::FETCH_COLUMN); // хранится только строка. не явл массивом
$allTests = $conn->prepare("SELECT title FROM tests");
$allTests->execute();
$allTests = $allTests->fetchAll(PDO::FETCH_COLUMN);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Админ-панель</title>
    <link rel="stylesheet" href="css/adminPanel.css">
    <link rel="stylesheet" href="css/burgerMenu.css">
    <link rel="stylesheet" href="css/themes.css">
    <script src="js/adminPanel.js" defer></script>
    <script src="js/theme-switcher.js" defer></script>
</head>
<body>

<!-- Проверка на роль Админа -->
<?php
    if (!isset($_SESSION['user']) || $_SESSION['user']['userRole'] !== 'admin')
      { ?>
        <p>Доступ воспрещён.</p>
        </body>
        </html>  
        <?php
        exit(); 
      } ?>


<header>
    <div class="logo"><h1>SeniorQuiz | Админ панель</h1></div>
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
    <?php if(isset($_SESSION['adminMessage']))
      {?>
        <p> <?php echo $_SESSION['adminMessage']?> </p>
    <?php unset($_SESSION['adminMessage']); } ?> <!-- удаление сообщения после вывода -->


    <button class="revealTestForm">Форма создания теста</button>


    <div id="forms">



    <form action="php/addTest.php" id="addTestForm" method="POST">
      <h2>Добавление теста</h2>

      <label for="title">Название:</label>
      <input type="text" name="title" id="title" placeholder="Название теста.." required>

      <label for="description">Описание:</label>
      <input type="text" name="description" id="description" placeholder="Описание теста.." required>

<!-- Кол-во вопросов + контейнер с вопросами -->
      <label for="questionsCount">Кол-во вопросов (макс. 15):</label>
<!-- readonly - отправляет, но не редактируем. disabled - не отправляет и не редактируем. -->
      <input type="number" name="questionsCount" id="questionsCount" readonly max="15" placeholder="Кол-во вопросов.."> <!-- max только при отправке формы -->

      <button class="addQBtn">+1 Вопрос</button>
      <button class="removeQBtn">-1 Вопрос</button>
      
      <div id="questions">

      </div>
<!-- -->

      <div class="results">

<!-- result - массив внутри массива $_POST -->
<!-- первые [] - индекс записи внутри массива -->
<!-- вторые [] - ключ, который присваивается к значению, введённому в инпут -->
 
  <!-- ВЫСОКИЙ (Индекс 0) -->
  <div class="resultHigh">
    <input type="text" name="results[0][title]" placeholder="Название (Высокий результат)" required>
    <textarea name="results[0][message]" placeholder="Описание результата.." required></textarea>
    <input type="number" name="results[0][min_score]" placeholder="Минимальный балл" required>
    <input type="number" name="results[0][max_score]" placeholder="Максимальный балл" required>
  </div>

  <!-- СРЕДНИЙ (Индекс 1) -->
  <div class="resultMedium">
    <input type="text" name="results[1][title]" placeholder="Название (Средний результат)" required>
    <textarea name="results[1][message]" placeholder="Описание результата.." required></textarea>
    <input type="number" name="results[1][min_score]" placeholder="Минимальный балл" required>
    <input type="number" name="results[1][max_score]" placeholder="Максимальный балл" required>
  </div>

  <!-- НИЗКИЙ (Индекс 2) -->
  <div class="resultLow">
    <input type="text" name="results[2][title]" placeholder="Название (Низкий результат)" required>
    <textarea name="results[2][message]" placeholder="Описание результата.." required></textarea>
    <input type="number" name="results[2][min_score]" placeholder="Минимальный балл" required>
    <input type="number" name="results[2][max_score]" placeholder="Максимальный балл" required>
  </div>

      </div>

      <label for="category">Выбор категории:</label>
      <select name="category" id="category">
        <?php foreach($allCategories as $category)
          { ?>
            <option value="<?php echo $category ?>"><?php echo $category ?></option>
         <?php } ?>
      </select>

      <input type="submit" value="Создать тест" class="submitTest">
    </form>





    <form action="php/addCategory.php" method="POST">
      <h2>Добавление категории</h2>
      <label for="addCategory">Название:</label>
      <input type="text" id="addCategory" name="addCategoryName" placeholder="Название категории.." required>
      <input type="submit" value="Добавить">
    </form>

    <form action="php/delCategory.php" method="POST">
      <h2>Удаление категории</h2>
      <label for="delCategory">Выберите категорию:</label>
      <select name="delCategory" id="delCategory">
        <?php foreach($allCategories as $category)
          { ?>
            <option value="<?php echo $category ?>"><?php echo $category ?></option>
         <?php } ?>
      </select>
      <input type="submit" value="Удалить">
    </form>

    <form action="php/delTest.php" method="POST">
      <h2>Удаление теста</h2>
      <label for="delTest">Выберите тест:</label>
      <select name="delTest" id="delTest">
        <?php foreach($allTests as $test)
          { ?>
            <option value="<?php echo $test ?>"><?php echo $test ?></option>
         <?php } ?>
      </select>
      <input type="submit" value="Удалить">
    </form>

    </div>
</body>
</html>