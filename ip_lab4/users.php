<?php
require_once 'config/db.php';

// Проверка прав администратора
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header('Location: index.php');
    exit();
}

// Обработка действий
if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = (int)$_GET['id'];

    // Не даем удалить самого себя
    if ($id != $_SESSION['user_id']) {
        if ($_GET['action'] == 'delete') {
            $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
            $stmt->execute([$id]);
        } 
        elseif ($_GET['action'] == 'make_admin') {
            $stmt = $pdo->prepare("UPDATE users SET role = 'admin' WHERE id = ?");
            $stmt->execute([$id]);
        } 
        elseif ($_GET['action'] == 'remove_admin') {
            $stmt = $pdo->prepare("UPDATE users SET role = 'user' WHERE id = ?");
            $stmt->execute([$id]);
        }
    }
    
    header('Location: users.php');
    exit();
}

// Получаем всех пользователей
$users = $pdo->query("SELECT * FROM users ORDER BY created_at DESC")->fetchAll();
?>
<?php include 'header.php'; ?>

<head>
    <title>Пользователи</title>
</head>

<div class="users-container">
    <h2 class="users-title">Управление пользователями</h2>
    
    <table class="users-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Логин</th>
                <th>Email</th>
                <th>Роль</th>
                <th>Дата</th>
                <th>Действия</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($users as $user): ?>
            <tr>
                <td><?php echo $user['id']; ?></td>
                <td>
                    <?php if (strpos($user['login'], 'test') !== false): ?>
                        <strong><?php echo $user['login']; ?></strong>
                    <?php else: ?>
                        <?php echo $user['login']; ?>
                    <?php endif; ?>
                </td>
                <td><?php echo $user['email']; ?></td>
                <td>
                    <?php if ($user['role'] == 'admin'): ?>
                        <span class="role-admin">Админ</span>
                    <?php else: ?>
                        <span class="role-user">Пользователь</span>
                    <?php endif; ?>
                </td>
                <td><?php echo $user['created_at']; ?></td>
                <td class="actions">
                    <?php if ($user['id'] != $_SESSION['user_id']): ?>
                        <?php if ($user['role'] != 'admin'): ?>
                            <a href="?action=make_admin&id=<?php echo $user['id']; ?>" 
                               class="action-link action-make-admin">Сделать админом</a>
                        <?php else: ?>
                            <a href="?action=remove_admin&id=<?php echo $user['id']; ?>" 
                               class="action-link action-remove-admin">Убрать админа</a>
                        <?php endif; ?>
                        <a href="?action=delete&id=<?php echo $user['id']; ?>" 
                           class="action-link action-delete" 
                           onclick="return confirm('Удалить пользователя?')">Удалить</a>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include 'footer.php'; ?>