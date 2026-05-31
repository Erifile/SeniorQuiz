<?php
session_start(); 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SeniorQuiz | Главная</title>
    <link rel="stylesheet" href="css/indexStyle.css">
    <link rel="stylesheet" href="css/burgerMenu.css">
    <link rel="stylesheet" href="css/themes.css">
    <script src="js/theme-switcher.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>

<header>
    <div class="navigation">
        <a href="#section1">Что такое программирование?</a>
        <a href="#section2">Плюсы инвестиций в PHP, JS, HTML, CSS</a>
        <a href="#section3">Наши Преимущества</a>
    </div>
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
    <section class="section1" id="section1">
        <div class="section1_Text">
            <h3>
                Программирование — это не просто код, это искусство создавать будущее.
            </h3>
            <p>
                В современном мире программирование стало таким же базовым навыком, как умение читать и писать. Но в отличие от естественных языков, язык кода позволяет вам не просто понимать мир, а менять его. Бэкенд на PHP отвечает за логику и данные, JavaScript оживляет интерфейсы, а HTML и CSS дарят пользователям красоту и удобство.
                Программирование учит мыслить структурно, разбивать сложные задачи на простые шаги и находить элегантные решения там, где другие видят хаос. Это постоянный вызов своему интеллекту, который никогда не надоедает.
            </p>
        </div>
        <img class="sectionImg" src="media/IndexImg1.jpeg" alt="">
    </section>

    <section class="section2" id="section2">
        <img class="sectionImg" src="media/IndexImg2.jpeg" alt="">
      <div class="section2_Text">
        <h3>
            Почему инвестировать в знания по PHP, JS, CSS и HTML — лучшая стратегия?
        </h3>
        <p>
            Цифровая экономика не стоит на месте. Сайты, приложения, онлайн-сервисы — всё это работает на четырёх китах: структура (HTML), стиль (CSS), логика (PHP) и интерактивность (JS). Владение этими технологиями открывает двери в любой IT-проект.
            Вот что вас ждёт в ближайшие 5-10 лет:
            Тотальный спрос: Даже ИИ генерирует код, но проверять, оптимизировать и архитектурно проектировать придётся человеку.
            Удалёнка и свобода: Разработчик на этих языках может работать из любой точки мира с зарплатой, кратно превышающей среднюю по региону.
            Карьерный рост: Junior → Middle → Senior → Team Lead или Architect. Чем глубже знания, тем выше цена вашего часа.
            Защита от безработицы: Пока есть интернет, нужны те, кто его создаёт.
            Знания устаревают быстро, но фундамент (логика, алгоритмы, понимание веба) остаётся с вами навсегда.
        </p>
      </div>
    </section>

<section class="section3" id="section3">
    <div class="section3_Text">
        <h3>
            Почему стоит пройти опрос именно у нас? И зачем вообще проверять себя?
        </h3>
        
        <div class="advantages">
            <h4>Преимущества нашего сайта-опросника:</h4>
            <ul>
                <li><strong>✅ Релевантность.</strong> Вопросы обновляются под актуальные стандарты PHP 8+, ES2023, CSS Grid/Flexbox и семантический HTML5. Никакого устаревшего мусора.</li>
                <li><strong>✅ Честность без воды.</strong> Короткие, ёмкие вопросы без «каверзных загадок». Мы проверяем реальные знания, а не умение угадывать.</li>
                <li><strong>✅ Мгновенный фидбек.</strong> После каждого ответа — пояснение. Вы не просто узнаёте ошибку, а понимаете <em>почему</em> правильно именно так.</li>
            </ul>
        </div>
        
        <div class="pluses">
            <h4>Плюсы испытания своих знаний (даже если вы гуру):</h4>
            <ul>
                <li><strong>🎯 Трезвая оценка.</strong> Часто нам кажется, что мы знаем тему на 100%, но опросник выявляет белые пятна за 10 минут.</li>
                <li><strong>💼 Подготовка к собеседованию.</strong> Лучше ошибиться на нашем тренажёре, чем на встрече с тимлидом из Google.</li>
                <li><strong>⚡ Азарт и мотивация.</strong> Набрать 90% и увидеть прогресс за неделю — лучшая дофаминовая подпитка для обучения.</li>
                <li><strong>⏱️ Экономия времени.</strong> Не нужно рыскать по форумам. Мы собрали самое главное в одном месте.</li>
            </ul>
        </div>
    </div>    
    <img class="sectionImg" src="media/IThand.png" alt="">   
</section>
<a href="catalog.php" class="cta-button">🧠 Перейти к тестам →</a>
    </main>
        <footer>
    <div class="footer-content">
        <div class="footer-brand">
            <h3>SeniorQuiz</h3>
            <p>Испытаем ваши навыки</p>
        </div>
        <div class="footer-links">
            <a href="catalog.php">Тесты</a>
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