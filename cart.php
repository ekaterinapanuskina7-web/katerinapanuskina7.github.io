<?php
// cart.php - корзина
ob_start();
require_once 'config.php';
require_once 'header.php';

$cart = getCart();
$courses = [];

if (!empty($cart) && isset($pdo) && $pdo !== null) {
    $ids = implode(',', array_map('intval', $cart));
    $stmt = $pdo->query("SELECT * FROM kursi WHERE id_kur IN ($ids)");
    $courses = $stmt->fetchAll();
}

// Удаление из корзины
if (isset($_POST['remove_from_cart'])) {
    removeFromCart($_POST['course_id']);
    header('Location: cart.php');
    ob_end_flush();
    exit;
}

// Очистка корзины
if (isset($_POST['clear_cart'])) {
    clearCart();
    header('Location: cart.php');
    ob_end_flush();
    exit;
}

// Подсчет общей стоимости
$totalPrice = 0;
foreach ($courses as $course) {
    $totalPrice += $course['cena'];
}
?>

<div class="card">
    <h1 style="margin-bottom: 2rem;">🛒 Корзина</h1>

    <?php if (empty($courses)): ?>
        <div style="text-align: center; padding: 3rem;">
            <p style="font-size: 1.2rem; color: #666; margin-bottom: 2rem;">Корзина пуста</p>
            <a href="index.php" class="btn btn-primary">Перейти к курсам</a>
        </div>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Курс</th>
                    <th>Статус</th>
                    <th>Цена</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($courses as $course): ?>
                <tr>
                    <td><?php echo htmlspecialchars($course['name']); ?></td>
                    <td>
                        <span class="course-status <?php echo $course['status'] == 'Активен' ? 'status-active' : 'status-development'; ?>">
                            <?php echo htmlspecialchars($course['status']); ?>
                        </span>
                    </td>
                    <td><?php echo number_format($course['cena'], 0, '', ' '); ?> ₽</td>
                    <td>
                        <form method="POST">
                            <input type="hidden" name="course_id" value="<?php echo $course['id_kur']; ?>">
                            <button type="submit" name="remove_from_cart" class="btn btn-outline" style="padding: 0.5rem 1rem;">
                                Удалить
                            </button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="total-price">
            Итого: <?php echo number_format($totalPrice, 0, '', ' '); ?> ₽
        </div>

        <div style="display: flex; gap: 1rem; justify-content: flex-end; margin-top: 2rem;">
            <form method="POST">
                <button type="submit" name="clear_cart" class="btn btn-outline">Очистить корзину</button>
            </form>
            <?php if (isLoggedIn()): ?>
                <a href="#" class="btn btn-primary" onclick="alert('Функция оплаты в разработке')">Оформить заказ</a>
            <?php else: ?>
                <a href="login.php" class="btn btn-primary">Войдите для оформления</a>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>

<?php 
require_once 'footer.php';
ob_end_flush();
?>