<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Генерация изображения на PHP</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <h1>🎨 Генерация изображения на PHP</h1>
    
    <div class="image-container">
        <img src="generate_image.php?t=<?php echo time(); ?>" alt="Сгенерированное изображение">
    </div>
    
    <button onclick="location.reload()">Обновить изображение</button>
</body>
</html>