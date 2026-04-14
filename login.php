<?php
// login.php - страница входа
ob_start();
require_once 'config.php';
require_once 'header.php';

if (function_exists('isLoggedIn') && isLoggedIn()) {
    header('Location: index.php');
    ob_end_flush();
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $login = $_POST['login'];
    $password = $_POST['password'];
    
    if (isset($pdo) && $pdo !== null) {
        try {
            $stmt = $pdo->prepare("SELECT * FROM klient WHERE login = ? AND password = ?");
            $stmt->execute([$login, $password]);
            $user = $stmt->fetch();
            
            if ($user) {
                $_SESSION['user_id'] = $user['id_kl'];
                $_SESSION['user_login'] = $user['login'];
                $_SESSION['user_rol'] = $user['rol'];
                $_SESSION['user_fio'] = $user['fio'];
                header('Location: index.php');
                ob_end_flush();
                exit;
            } else {
                $error = 'Неверный логин или пароль';
            }
        } catch(PDOException $e) {
            $error = 'Ошибка базы данных';
        }
    } else {
        $error = 'Нет подключения к базе данных';
    }
}
?>

<div class="card" style="max-width: 500px; margin: 0 auto;">
    <h1 style="text-align: center; margin-bottom: 2rem;">🔐 Вход в систему</h1>
    
    <?php if ($error): ?>
        <div class="alert alert-error"><?php echo $error; ?></div>
    <?php endif; ?>
    
    <form method="POST">
        <div class="form-group">
            <label>Логин</label>
            <input type="text" name="login" required placeholder="Введите логин">
        </div>
        
        <div class="form-group">
            <label>Пароль</label>
            <input type="password" name="password" required placeholder="Введите пароль">
        </div>
        
        <button type="submit" class="btn btn-primary" style="width: 100%;">Войти</button>
    </form>
    
    <p style="text-align: center; margin-top: 1rem;">
        Нет аккаунта? <a href="register.php" style="color: #667eea;">Зарегистрируйтесь</a>
    </p>
</div>

<?php 
require_once 'footer.php';
ob_end_flush();
?>