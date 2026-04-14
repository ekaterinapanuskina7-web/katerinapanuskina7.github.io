<?php
// index.php - главная страница
ob_start();
require_once 'config.php';
require_once 'header.php';

// Получаем все курсы
$courses = [];
if (isset($pdo) && $pdo !== null) {
    try {
        $stmt = $pdo->query("SELECT * FROM kursi ORDER BY id_kur DESC");
        $courses = $stmt->fetchAll();
    } catch(PDOException $e) {
        $error = "Ошибка при загрузке курсов";
    }
}

// Получаем преподавателей
$instructors = [];
if (isset($pdo) && $pdo !== null) {
    try {
        $stmt = $pdo->query("SELECT * FROM prepodavateli");
        $instructors = $stmt->fetchAll();
        // Индексируем по id для быстрого доступа
        $instructorsById = [];
        foreach ($instructors as $inst) {
            $instructorsById[$inst['id_prep']] = $inst;
        }
    } catch(PDOException $e) {
        // Игнорируем ошибку
    }
}

// Обработка добавления в корзину
if (isset($_POST['add_to_cart'])) {
    addToCart($_POST['course_id']);
    $success = "Курс добавлен в корзину!";
}
?>

<div class="card">
    <h1 style="text-align: center; margin-bottom: 2rem;">📚 Наши курсы</h1>
    
    <?php if (isset($success)): ?>
        <div class="alert alert-success"><?php echo $success; ?></div>
    <?php endif; ?>
    
    <?php if (isset($error)): ?>
        <div class="alert alert-error"><?php echo $error; ?></div>
    <?php endif; ?>

    <?php if (empty($courses)): ?>
        <div style="text-align: center; padding: 3rem;">
            <p style="font-size: 1.2rem; color: #666;">Пока нет доступных курсов</p>
        </div>
    <?php else: ?>
        <div class="grid">
            <?php foreach ($courses as $course): ?>
            <div class="course-card">
                <div class="course-image">
                    <?php 
                    $icons = ['📐', '🧪', '💻', '📊', '🌍', '🎨', '🎵', '📝'];
                    echo $icons[$course['id_kur'] % count($icons)];
                    ?>
                </div>
                <div class="course-info">
                    <h3 class="course-title"><?php echo htmlspecialchars($course['name']); ?></h3>
                    <div>
                        <span class="course-status <?php echo $course['status'] == 'Активен' ? 'status-active' : 'status-development'; ?>">
                            <?php echo htmlspecialchars($course['status']); ?>
                        </span>
                    </div>
                    <div class="course-price">
                        <?php echo number_format($course['cena'], 0, '', ' '); ?> ₽
                    </div>
                    <form method="POST">
                        <input type="hidden" name="course_id" value="<?php echo $course['id_kur']; ?>">
                        <button type="submit" name="add_to_cart" class="btn btn-primary" style="width: 100%;">
                            Записаться на курс
                        </button>
                    </form>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<div class="card" style="margin-top: 2rem;">
    <h2 style="text-align: center; margin-bottom: 2rem;">👨‍🏫 Наши преподаватели</h2>
    
    <div class="grid">
        <?php foreach ($instructors as $instructor): ?>
        <div style="background: white; padding: 1.5rem; border-radius: 15px; text-align: center;">
            <div style="font-size: 3rem; margin-bottom: 1rem;">👤</div>
            <h3><?php echo htmlspecialchars($instructor['fio']); ?></h3>
            <p style="color: #667eea; font-weight: 500;"><?php echo htmlspecialchars($instructor['doljnost']); ?></p>
            <p style="color: #666;">тел: <?php echo htmlspecialchars($instructor['telefon']); ?></p>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<?php 
require_once 'footer.php';
ob_end_flush();
?>