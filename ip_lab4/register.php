<?php require_once 'config/db.php'; ?>
<?php include 'header.php'; ?>

<?php
$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = trim($_POST['login'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';
    
    // Валидация
    if (strlen($login) < 3) {
        $errors[] = "Логин должен быть минимум 3 символа";
    }
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Некорректный email";
    }
    
    if (strlen($password) < 6) {
        $errors[] = "Пароль должен быть минимум 6 символов";
    }
    
    if ($password !== $confirm) {
        $errors[] = "Пароли не совпадают";
    }
    
    if (empty($errors)) {
        // Проверка существования пользователя
        $stmt = $pdo->prepare("SELECT id FROM users WHERE login = ? OR email = ?");
        $stmt->execute([$login, $email]);
        
        if ($stmt->fetch()) {
            $errors[] = "Пользователь с таким логином или email уже существует";
        } else {
            // Хеширование пароля
            $hash = password_hash($password, PASSWORD_DEFAULT);
            
            // Добавление в БД (по умолчанию роль 'user')
            $stmt = $pdo->prepare("INSERT INTO users (login, email, password) VALUES (?, ?, ?)");
            
            if ($stmt->execute([$login, $email, $hash])) {
                $success = "Регистрация успешна! Теперь вы можете войти.";
            } else {
                $errors[] = "Ошибка при регистрации";
            }
        }
    }
}
?>
<head>
    <title>Регистрация</title>
</head>

<div class="form">
    <h2 class="form-title">Регистрация</h2>
    
    <?php if (!empty($errors)): ?>
        <div class="error">
            <?php foreach($errors as $error): ?>
                <p class="error-text"><?php echo $error; ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
    
    <?php if ($success): ?>
        <div class="success">
            <?php echo $success; ?>
        </div>
    <?php endif; ?>
    
    <form class="register-form" action="register.php" method="POST">
        <input class="input" type="text" name="login" placeholder="Логин" required 
               value="<?php echo htmlspecialchars($_POST['login'] ?? ''); ?>">
        
        <input class="input"type="email" name="email" placeholder="Email" required 
               value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
        
        <input class="input" type="password" name="password" placeholder="Пароль" required>
        
        <input class="input" type="password" name="confirm_password" placeholder="Подтверждение пароля" required>
        
        <button class="btn" type="submit">
            Зарегистрироваться
        </button>
        
        <p>Уже есть аккаунт? <a class="form-link"href="login.php">Войти</a></p>
    </form>
</div>

<?php include 'footer.php'; ?>