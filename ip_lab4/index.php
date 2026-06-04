<?php require_once 'config/db.php'; ?>
<?php include 'header.php'; ?>

<head>
    <title>Главная</title>
</head>
<body>
    <div style="text-align: center; padding: 50px;">
        <h1>Добро пожаловать на сайт!</h1>
        <p>Это главная страница с галереей</p>

        <?php if (!isAuth()): ?>
            <p><a href="register.php">Зарегистрируйтесь</a> или <a href="login.php">войдите</a>, чтобы увидеть галерею</p>
        <?php else: ?>
            <p><a href="gallery.php">Перейти в галерею</a></p>
        <?php endif; ?>
    </div>
</body>

<?php include 'footer.php'; ?>