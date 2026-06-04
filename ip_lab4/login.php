<?php require_once 'config/db.php'; ?>
<?php include 'header.php'; ?>

<?php
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = trim($_POST['login'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (empty($login) || empty($password)) {
        $error = "Заполните все поля";
    } else {
        // Поиск пользователя по логину или email
        $stmt = $pdo->prepare("SELECT * FROM users WHERE login = ? OR email = ?");
        $stmt->execute([$login, $login]);
        $user = $stmt->fetch();
        
        if ($user && password_verify($password, $user['password'])) {
            // Успешный вход
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_login'] = $user['login'];
            $_SESSION['user_role'] = $user['role'];
            
            header('Location: index.php');
            exit();
        } else {
            $error = "Неверный логин/email или пароль";
        }
    }
}

// Сообщение о необходимости авторизации
if (isset($_GET['error']) && $_GET['error'] == 'auth_required') {
    $error = "Необходимо войти для доступа к галерее";
}
?>
<head>
    <title>Вход</title>
</head>

<div class="form-container">
    <div class="form">
        <h2 class="form-title">Вход</h2>
        
        <?php if ($error): ?>
            <div class="error-message">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>
        
        <?php if (isset($_GET['registered'])): ?>
            <div class="success-message">
                Регистрация успешна! Теперь вы можете войти.
            </div>
        <?php endif; ?>
        
        <form method="POST" class="form-fields">
            <input type="text" name="login" placeholder="Логин или Email" required class="form-input">
            
            <input type="password" name="password" placeholder="Пароль" required class="form-input">
            
            <button type="submit" class="form-button">
                Войти
            </button>
            
            <p class="form-text">Нет аккаунта? <a href="register.php" class="form-link">Зарегистрироваться</a></p>
        </form>
    </div>
</div>

<?php include 'footer.php'; ?>