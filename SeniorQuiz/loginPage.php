<?php
session_start();
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">  
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SeniorQuiz | Авторизация</title>
    <link rel="stylesheet" href="css/regStyle.css">
    <link rel="stylesheet" href="css/themes.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="js/theme-switcher.js" defer></script>
</head> 
<body>
    <?php if (isset($_SESSION['message'])): ?>
        <div class="message"><?= htmlspecialchars($_SESSION['message']) ?></div>
        <?php unset($_SESSION['message']); ?>
    <?php endif; ?>

    <main class="main"> 
        <div class="register-container">
            <!-- Левая часть 70% с картинкой монитора и текстом -->
            <div class="hero-section">
                <div class="back-code">
                    <img class="heroBack" src="media/heroBack1.jpeg" alt="">
                </div>
            </div>

            <!-- Правая часть 30% регистрация + переключатель тем -->
            <div class="registration-section">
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
                            <span class="menu__item theme-label">
                                <i class="fas fa-moon"></i> Тёмная тема
                            </span>
                            <label class="theme-switch">
                                <input type="checkbox" id="themeToggle">
                                <span class="slider round"></span>
                            </label>
                        </li>
                    </ul>
                </div>

    <!-- Форма авторизации -->
                <form action="php/auth.php" method="POST">
                    <div class="register-form">
                        <div class="form-title">SeniorQuiz
                            <p class="form-code-isp">Испытай свои знания в коде!</p>
                        </div>

                        <div class="input-group">
                            <label><i class="far fa-user"></i> Логин / Email</label>
                            <div class="input-field">
                                <i class="fas fa-code-branch"></i>
                                <input type="text" name="login" placeholder="code_lover" required>
                            </div>
                        </div>

                        <div class="input-group">
                            <label><i class="fas fa-lock"></i> Пароль</label>
                            <div class="input-field">
                                <i class="fas fa-key"></i>
                                <input type="password" name="password" placeholder="••••••••" required>
                            </div>
                        </div>

                        <button type="submit" class="register-btn">
                            <span>Войти</span>
                            <i class="fas fa-arrow-right"></i>
                        </button>
                        
                        <div class="additional-links">
                            Нет аккаунта? <a href="RegisterPage.php">Зарегистрироваться</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </main>                
</body>
</html>