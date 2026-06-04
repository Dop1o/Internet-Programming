<?php
require_once 'config/db.php';

// Проверка авторизации
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php?error=auth_required');
    exit();
}
?>
<?php include 'header.php'; ?>
<head>
    <title>Галерея</title>
</head>
<h1 class="title">Галерея</h1>
<p class="description">Кликните на изображение, чтобы увеличить его</p>

<div class="gallery">
    <div class="container">
        <div class="columns" id="gallery-columns">
            
        </div>
    </div>

    <div id="big-image-container">
        <img id="big-image" src="" alt="Увеличенное изображение" style="display: none;">
    </div>
</div>

<script src="scripts/script.js"></script>
<?php include 'footer.php'; ?>