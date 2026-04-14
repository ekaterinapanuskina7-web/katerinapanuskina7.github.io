<?php
// register.php - регистрация
ob_start();
require_once 'config.php';
require_once 'header.php';

if (function_exists('isLoggedIn') && isLoggedIn()) {
    header('Location: index.php');
    ob_end_flush();
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $fio = $_POST['fio'];
    $telefon = $_POST['telefon'];
    $login = $_POST['login'];
    $password = $_POST['password'];
    $password_confirm = $_POST['password_confirm'];
    
    if (isset($pdo) && $pdo !== null) {
        try {
            // Проверка существования логина
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM klient WHERE login = ?");
            $stmt->execute([$login]);
            $count = $stmt->fetchColumn();
            
            if ($count > 0) {
                $error = 'Пользователь с таким логином уже существует';
            } elseif ($password !== $password_confirm) {
                $error = 'Пароли не совпадают';
            } else {
                // Добавление нового пользователя (роль 0 - обычный пользователь)
                $stmt = $pdo->prepare("INSERT INTO klient (fio, telefon, login, password, rol) VALUES (?, ?, ?, ?, 0)");
                if ($stmt->execute([$fio, $telefon, $login, $password])) {
                    $success = 'Регистрация успешна! Теперь вы можете войти.';
                } else {
                    $error = 'Ошибка при регистрации';
                }
            }
        } catch(PDOException $e) {
            $error = 'Ошибка базы данных: ' . $e->getMessage();
        }
    } else {
        $error = 'Нет подключения к базе данных';
    }
}
?>

<div class="card" style="max-width: 500px; margin: 0 auto;">
    <h1 style="text-align: center; margin-bottom: 2rem;">📝 Регистрация</h1>
    
    <?php if ($error): ?>
        <div class="alert alert-error"><?php echo $error; ?></div>
    <?php endif; ?>
    
    <?php if ($success): ?>
        <div class="alert alert-success"><?php echo $success; ?></div>
        <div style="text-align: center;">
            <a href="login.php" class="btn btn-primary">Войти</a>
        </div>
    <?php else: ?>
        <form method="POST">
            <div class="form-group">
                <label>ФИО</label>
                <input type="text" name="fio" required placeholder="Иванов Иван Иванович">
            </div>
            
            <div class="form-group">
                <label>Телефон</label>
                <input type="number" name="telefon" required placeholder="89991234567">
            </div>
            
            <div class="form-group">
                <label>Логин</label>
                <input type="text" name="login" required placeholder="Придумайте логин">
            </div>
            
            <div class="form-group">
                <label>Пароль</label>
                <input type="password" name="password" required placeholder="Придумайте пароль">
            </div>
            
            <div class="form-group">
                <label>Подтверждение пароля</label>
                <input type="password" name="password_confirm" required placeholder="Повторите пароль">
            </div>
            
            <button type="submit" class="btn btn-primary" style="width: 100%;">Зарегистрироваться</button>
        </form>
        
        <p style="text-align: center; margin-top: 1rem;">
            Уже есть аккаунт? <a href="login.php" style="color: #667eea;">Войдите</a>
        </p>
    <?php endif; ?>
</div>

<?php 
require_once 'footer.php';
ob_end_flush();
?>