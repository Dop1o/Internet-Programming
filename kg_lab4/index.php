<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Lab4</title>
</head>
<body>
    <div id="basket" class="basket empty"></div>

    <div class="buttons">
        <button onclick="btn_click()">
            Кнопка
        </button>    
    </div>

    <script>
        let click = 0;
        function btn_click() {
            click++;

            if (click > 4) {
                click = 1;
            }
            
            const basket = document.getElementById('basket');

            if (click === 0 || click === 4) {
                basket.className = 'basket empty';
            }
            else if (click === 1) {
                    basket.className = 'basket red';
                } 
            else if (click === 2) {
                basket.className = 'basket green';
            } 
            else if (click === 3) {
                basket.className = 'basket orange';
            } 
    }
    </script>
</body>

</html>