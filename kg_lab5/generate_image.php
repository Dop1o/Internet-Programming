<?php

// Создаем изображение 600x400 пикселей
$width = 600;
$height = 400;
$image = imagecreatetruecolor($width, $height);

// Включаем сглаживание для более красивых линий и фигур
imageantialias($image, true);

// Определяем цвета (RGB)
$colors = [
    'background' => imagecolorallocate($image, 240, 240, 245),  // Светло-серый фон
    'red' => imagecolorallocate($image, 255, 99, 71),          // Томатно-красный
    'blue' => imagecolorallocate($image, 70, 130, 180),        // Стальной синий
    'green' => imagecolorallocate($image, 60, 179, 113),       // Средне-зеленый
    'yellow' => imagecolorallocate($image, 255, 215, 0),       // Золотой
    'purple' => imagecolorallocate($image, 147, 112, 219),     // Средне-фиолетовый
    'orange' => imagecolorallocate($image, 255, 140, 0),       // Темно-оранжевый
    'black' => imagecolorallocate($image, 0, 0, 0),            // Черный
    'white' => imagecolorallocate($image, 255, 255, 255)       // Белый
];

// Заливаем фон
imagefill($image, 0, 0, $colors['background']);

// 1. Рисуем прямоугольник
imagefilledrectangle($image, 50, 50, 150, 120, $colors['red']);

// 2. Рисуем эллипс
imagefilledellipse($image, 280, 85, 120, 80, $colors['blue']);

// 3. Рисуем треугольник (закрашенный многоугольник)
$triangle = [
    450, 40,   // Вершина 1
    550, 115,  // Вершина 2
    400, 115   // Вершина 3
];
imagefilledpolygon($image, $triangle, 3, $colors['green']);

// 4. Рисуем круг (окружность)
imageellipse($image, 100, 250, 80, 80, $colors['purple']);

// 5. Рисуем линию
imageline($image, 200, 200, 350, 300, $colors['orange']);
imageline($image, 350, 200, 200, 300, $colors['orange']); // Добавляем вторую линию для креста

// 6. Рисуем звезду (простой многоугольник)
$star = [
    450, 210,  // Центр
    500, 250,  // Правая точка
    480, 300,  // Нижняя правая
    420, 300,  // Нижняя левая
    400, 250   // Левая точка
];
imagefilledpolygon($image, $star, 5, $colors['yellow']);

// Добавляем текст для подписи элементов
imagestring($image, 5, 60, 25, 'Rectangle', $colors['black']);
imagestring($image, 5, 250, 20, 'Ellipse', $colors['black']);
imagestring($image, 5, 420, 20, 'Triangle', $colors['black']);
imagestring($image, 5, 75, 190, 'Circle', $colors['black']);
imagestring($image, 5, 260, 190, 'Lines', $colors['black']);
imagestring($image, 5, 435, 190, 'Star', $colors['black']);

// Устанавливаем заголовок для вывода изображения
header('Content-Type: image/png'); // отправляет HTTP заголовок браузеру

// Выводим изображение
imagepng($image);

// Освобождаем память
imagedestroy($image);

?>