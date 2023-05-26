<?php
// Подключение к базе данных
include "db-conect.php";
// Запуск сессии
session_start();

// Функция для проверки авторизации пользователя
function isAuthorized() {
    return isset($_SESSION['authorized']) && $_SESSION['authorized'] === true;
}

// Функция для проверки правильности логина и пароля
function authenticate($username, $password) {
    global $conn;
    
    // Выполнение запроса к базе данных для проверки логина и пароля
    $query = "SELECT * FROM users WHERE username = '$username' AND password = '$password'";
    $result = mysqli_query($conn, $query);
    
    if (mysqli_num_rows($result) === 1) {
        return true;
    } else {
        return false;
    }
}

// Обработка формы авторизации
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];
    
    if (authenticate($username, $password)) {
        // Авторизация успешна, создание сессии
        $_SESSION['authorized'] = true;
        $_SESSION['username'] = $username;
        
        // Перенаправление на защищенную страницу
        header('Location: protected_page.php');
        exit;
    } else {
        // Неверные учетные данные, вывод ошибки
        $error_message = 'Неверное имя пользователя или пароль.';
    }
}
?>

<!DOCTYPE html>
<html>
<head>
	<title>Home</title>
    <link rel="stylesheet" type="text/css" href="style.css">
    <style>
        #video{
            width: 960px;
            height: 500px;
            box-shadow: 0px 0px 20px #cccccc;
        }
        #description{
            padding-top: 20px;
        }
    </style>
</head>
<body>
    <div id="root">
        <?php include "header.html"; ?>
        <div id="content">
            <div id="video">
            <iframe width="100%" height="100%" src="https://www.youtube.com/embed/<?php if (isset($_GET["f"])){ echo $res["video.url"];} ?>?autoplay=1" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
            </div>
            <div id="description">
                "ничего нет"
            </div>
        </div>
        <div id="footer">

        </div>
    </div>
	<script src="timer.js"></script>
	
</body>
</html>