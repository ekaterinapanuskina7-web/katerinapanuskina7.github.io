<?php
// debug.php - проверка системы
session_start();

echo "<h1>🔧 Диагностика сайта Корочки.Есть</h1>";

// Проверка файлов
echo "<h2>Проверка файлов:</h2>";
$files = ['config.php', 'header.php', 'footer.php', 'index.php', 'cart.php', 'login.php', 'register.php', 'admin.php', 'logout.php'];
foreach ($files as $file) {
    if (file_exists($file)) {
        echo "✅ $file найден<br>";
    } else {
        echo "❌ $file НЕ найден<br>";
    }
}

// Проверка подключения к БД
echo "<h2>Подключение к БД:</h2>";
require_once 'config.php';

if (isset($pdo) && $pdo !== null) {
    echo "✅ Подключение к БД успешно<br>";
    
    // Проверка таблиц
    try {
        $tables = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
        echo "Таблицы в базе данных: " . implode(', ', $tables) . "<br>";
        
        // Подсчет записей
        $counts = [];
        foreach ($tables as $table) {
            $count = $pdo->query("SELECT COUNT(*) FROM $table")->fetchColumn();
            $counts[$table] = $count;
        }
        echo "<pre>";
        print_r($counts);
        echo "</pre>";
        
    } catch(PDOException $e) {
        echo "❌ Ошибка при запросе: " . $e->getMessage() . "<br>";
    }
} else {
    echo "❌ Подключение к БД не установлено<br>";
    if (isset($_SESSION['db_error'])) {
        echo "Ошибка: " . $_SESSION['db_error'] . "<br>";
    }
}

// Проверка сессии
echo "<h2>Сессия:</h2>";
echo "<pre>";
print_r($_SESSION);
echo "</pre>";

// Тестовые учетные данные
echo "<h2>Тестовые учетные данные:</h2>";
echo "Админ: login: j8, password: 555<br>";
echo "Пользователь: login: f8, password: 333<br>";
?>