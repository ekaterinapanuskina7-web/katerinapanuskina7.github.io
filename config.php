<?php
// config.php - настройки подключения к БД
session_start();

$host = 'MySQL-8.4';
$dbname = 'kyrsi';
$username = 'root';
$password = '';

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );
} catch(PDOException $e) {
    $_SESSION['db_error'] = $e->getMessage();
    $pdo = null;
}

// Функции для работы с корзиной
function getCart() {
    return isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
}

function addToCart($courseId) {
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
    if (!in_array($courseId, $_SESSION['cart'])) {
        $_SESSION['cart'][] = $courseId;
    }
}

function removeFromCart($courseId) {
    if (isset($_SESSION['cart'])) {
        $key = array_search($courseId, $_SESSION['cart']);
        if ($key !== false) {
            unset($_SESSION['cart'][$key]);
            $_SESSION['cart'] = array_values($_SESSION['cart']);
        }
    }
}

function clearCart() {
    $_SESSION['cart'] = [];
}

// Проверка роли пользователя
function isAdmin() {
    return isset($_SESSION['user_rol']) && $_SESSION['user_rol'] == 1;
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}
?>