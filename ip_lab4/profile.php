<?php
require_once 'config/db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// Получаем данные пользователя
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();
?>

<?php include 'header.php'; ?>

<head>
    <title>Профиль</title>
    <link rel="stylesheet" href="styles/profile.css">
</head>

<div class="profile">
    <h2>Личные данные</h2>
    
    <div class="profile-info">
        <p><strong>Логин:</strong> <?php echo htmlspecialchars($user['login']); ?></p>
        <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
        <p><strong>Роль:</strong> <?php echo $user['role'] == 'admin' ? 'Администратор' : 'Пользователь'; ?></p>
        <p><strong>Дата регистрации:</strong> <?php echo $user['created_at']; ?></p>
    </div>
</div>

<?php include 'footer.php'; ?>