<?php


session_start(); // доступ к текущей сессии
session_unset(); // полностью очищает массив $_SESSION, делая его пустым ([])
session_destroy(); // удаляет файл сессии с жесткого диска сервера
header("Location:../loginPage.php");
exit();