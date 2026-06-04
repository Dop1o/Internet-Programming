<?php
function isAuth() {
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles/index_style.css">
    <link rel="stylesheet" href="styles/login_style.css">
    <link rel="stylesheet" href="styles/register.css">
    <link rel="stylesheet" href="styles/profile.css">
    <link rel="stylesheet" href="styles/users.css">
    <style>
        .header-link:hover {
            color: blue;
        }
    </style>
</head>
<body>
    <header class="header">
        <nav class="nav">
            <a class="header-link" href="index.php">Главная</a>
            <a class="header-link" href="gallery.php">Галерея</a>
            
            <?php if (isAdmin()): ?>
                <a  class="header-link" href="users.php">Пользователи</a>
            <?php endif; ?>
            
            <?php if (!isAuth()): ?>
                <a  class="header-link" href="login.php">Войти</a>
                <a  class="header-link" href="register.php">Регистрация</a>
            <?php else: ?>
                <a class="header-link" href="profile.php"><?php echo htmlspecialchars($_SESSION['user_login']); ?></a>
                <a  class="header-link" href="logout.php">Выйти</a>
            <?php endif; ?>
        </nav>
    </header>
    <main>