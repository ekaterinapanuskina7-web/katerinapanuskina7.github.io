<?php
// admin.php - панель администратора
ob_start();
require_once 'config.php';
require_once 'header.php';

if (!function_exists('isAdmin') || !isAdmin()) {
    header('Location: index.php');
    ob_end_flush();
    exit;
}

$active_tab = isset($_GET['tab']) ? $_GET['tab'] : 'dashboard';

// Получение статистики
$stats = [
    'courses' => 0,
    'students' => 0,
    'instructors' => 0,
    'categories' => 0
];

if (isset($pdo) && $pdo !== null) {
    try {
        $stats['courses'] = $pdo->query("SELECT COUNT(*) FROM kursi")->fetchColumn();
        $stats['students'] = $pdo->query("SELECT COUNT(*) FROM klient WHERE rol = 0")->fetchColumn();
        $stats['instructors'] = $pdo->query("SELECT COUNT(*) FROM prepodavateli")->fetchColumn();
        $stats['categories'] = $pdo->query("SELECT COUNT(*) FROM kategorii")->fetchColumn();
    } catch(PDOException $e) {
        // Игнорируем ошибки
    }
}

// Обработка добавления курса
if (isset($_POST['add_course'])) {
    $name = $_POST['name'];
    $cena = $_POST['cena'];
    $status = $_POST['status'];
    
    try {
        $stmt = $pdo->prepare("INSERT INTO kursi (name, cena, status) VALUES (?, ?, ?)");
        $stmt->execute([$name, $cena, $status]);
        $success = "Курс успешно добавлен!";
    } catch(PDOException $e) {
        $error = "Ошибка при добавлении курса: " . $e->getMessage();
    }
}

// Обработка добавления преподавателя
if (isset($_POST['add_instructor'])) {
    $fio = $_POST['fio'];
    $telefon = $_POST['telefon'];
    $doljnost = $_POST['doljnost'];
    
    try {
        $stmt = $pdo->prepare("INSERT INTO prepodavateli (fio, telefon, doljnost) VALUES (?, ?, ?)");
        $stmt->execute([$fio, $telefon, $doljnost]);
        $success = "Преподаватель успешно добавлен!";
    } catch(PDOException $e) {
        $error = "Ошибка при добавлении преподавателя: " . $e->getMessage();
    }
}

// Получение списков
$courses = $pdo->query("SELECT * FROM kursi")->fetchAll();
$instructors = $pdo->query("SELECT * FROM prepodavateli")->fetchAll();
$students = $pdo->query("SELECT * FROM klient WHERE rol = 0")->fetchAll();
$categories = $pdo->query("
    SELECT k.*, kl.fio as student_fio, kr.name as course_name, pr.fio as instructor_fio 
    FROM kategorii k
    JOIN klient kl ON k.id_kl = kl.id_kl
    JOIN kursi kr ON k.id_kur = kr.id_kur
    JOIN prepodavateli pr ON k.id_prep = pr.id_prep
")->fetchAll();
?>

<div class="card">
    <h1 style="margin-bottom: 2rem;">👑 Панель администратора</h1>
    
    <!-- Вкладки -->
    <div style="display: flex; gap: 1rem; margin-bottom: 2rem; border-bottom: 2px solid #e0e0e0; padding-bottom: 1rem;">
        <a href="?tab=dashboard" class="btn <?php echo $active_tab == 'dashboard' ? 'btn-primary' : 'btn-outline'; ?>">Дашборд</a>
        <a href="?tab=courses" class="btn <?php echo $active_tab == 'courses' ? 'btn-primary' : 'btn-outline'; ?>">Курсы</a>
        <a href="?tab=instructors" class="btn <?php echo $active_tab == 'instructors' ? 'btn-primary' : 'btn-outline'; ?>">Преподаватели</a>
        <a href="?tab=students" class="btn <?php echo $active_tab == 'students' ? 'btn-primary' : 'btn-outline'; ?>">Студенты</a>
        <a href="?tab=categories" class="btn <?php echo $active_tab == 'categories' ? 'btn-primary' : 'btn-outline'; ?>">Записи</a>
    </div>
    
    <?php if (isset($success)): ?>
        <div class="alert alert-success"><?php echo $success; ?></div>
    <?php endif; ?>
    
    <?php if (isset($error)): ?>
        <div class="alert alert-error"><?php echo $error; ?></div>
    <?php endif; ?>
    
    <!-- Дашборд -->
    <?php if ($active_tab == 'dashboard'): ?>
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-number"><?php echo $stats['courses']; ?></div>
                <div class="stat-label">Всего курсов</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo $stats['students']; ?></div>
                <div class="stat-label">Студентов</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo $stats['instructors']; ?></div>
                <div class="stat-label">Преподавателей</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo $stats['categories']; ?></div>
                <div class="stat-label">Записей на курсы</div>
            </div>
        </div>
        
        <h2>Последние курсы</h2>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Название</th>
                    <th>Цена</th>
                    <th>Статус</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach (array_slice($courses, 0, 5) as $course): ?>
                <tr>
                    <td><?php echo $course['id_kur']; ?></td>
                    <td><?php echo htmlspecialchars($course['name']); ?></td>
                    <td><?php echo number_format($course['cena'], 0, '', ' '); ?> ₽</td>
                    <td><?php echo htmlspecialchars($course['status']); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
    
    <!-- Управление курсами -->
    <?php if ($active_tab == 'courses'): ?>
        <h2>Добавить новый курс</h2>
        <form method="POST" style="margin-bottom: 2rem;">
            <div class="form-group">
                <label>Название курса</label>
                <input type="text" name="name" required>
            </div>
            <div class="form-group">
               <label>Цена (₽)</label>
                <input type="number" name="cena" required>
            </div>
            <div class="form-group">
                <label>Статус</label>
                <select name="status" required>
                    <option value="Активен">Активен</option>
                    <option value="В разработке">В разработке</option>
                </select>
            </div>
            <button type="submit" name="add_course" class="btn btn-primary">Добавить курс</button>
        </form>
        
        <h2>Список курсов</h2>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Название</th>
                    <th>Цена</th>
                    <th>Статус</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($courses as $course): ?>
                <tr>
                    <td><?php echo $course['id_kur']; ?></td>
                    <td><?php echo htmlspecialchars($course['name']); ?></td>
                    <td><?php echo number_format($course['cena'], 0, '', ' '); ?> ₽</td>
                    <td>
                        <span class="course-status <?php echo $course['status'] == 'Активен' ? 'status-active' : 'status-development'; ?>">
                            <?php echo htmlspecialchars($course['status']); ?>
                        </span>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
    
    <!-- Управление преподавателями -->
    <?php if ($active_tab == 'instructors'): ?>
        <h2>Добавить преподавателя</h2>
        <form method="POST" style="margin-bottom: 2rem;">
            <div class="form-group">
                <label>ФИО преподавателя</label>
                <input type="text" name="fio" required>
            </div>
            <div class="form-group">
                <label>Телефон</label>
                <input type="text" name="telefon" required>
            </div>
            <div class="form-group">
                <label>Должность/Специализация</label>
                <input type="text" name="doljnost" required>
            </div>
            <button type="submit" name="add_instructor" class="btn btn-primary">Добавить преподавателя</button>
        </form>
        
        <h2>Список преподавателей</h2>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>ФИО</th>
                    <th>Телефон</th>
                    <th>Должность</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($instructors as $instructor): ?>
                <tr>
                    <td><?php echo $instructor['id_prep']; ?></td>
                    <td><?php echo htmlspecialchars($instructor['fio']); ?></td>
                    <td><?php echo htmlspecialchars($instructor['telefon']); ?></td>
                    <td><?php echo htmlspecialchars($instructor['doljnost']); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
    
    <!-- Список студентов -->
    <?php if ($active_tab == 'students'): ?>
        <h2>Список студентов</h2>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>ФИО</th>
                    <th>Телефон</th>
                    <th>Логин</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($students as $student): ?>
                <tr>
                    <td><?php echo $student['id_kl']; ?></td>
                    <td><?php echo htmlspecialchars($student['fio']); ?></td>
                    <td><?php echo $student['telefon']; ?></td>
                    <td><?php echo htmlspecialchars($student['login']); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
    
    <!-- Записи на курсы -->
    <?php if ($active_tab == 'categories'): ?>
        <h2>Записи на курсы</h2>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Студент</th>
                    <th>Курс</th>
                    <th>Преподаватель</th>
                    <th>Дата</th>
                    <th>Время</th>
                    <th>Группа</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($categories as $cat): ?>
                <tr>
                    <td><?php echo $cat['id_kateg']; ?></td>
                    <td><?php echo htmlspecialchars($cat['student_fio']); ?></td>
                    <td><?php echo htmlspecialchars($cat['course_name']); ?></td>
                    <td><?php echo htmlspecialchars($cat['instructor_fio']); ?></td>
                    <td><?php echo date('d.m.Y', strtotime($cat['data'])); ?></td>
                    <td><?php echo $cat['time']; ?></td>
                    <td><?php echo htmlspecialchars($cat['nab_gr']); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<?php 
require_once 'footer.php';
ob_end_flush();
?>