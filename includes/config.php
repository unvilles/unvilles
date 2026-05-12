<?php
// Конфигурация базы данных
define('DB_HOST', 'localhost');
define('DB_NAME', 'dance_festival');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// Настройки приложения
define('APP_NAME', 'Neon Dance Festival');
define('APP_URL', 'http://localhost');

// Функция подключения к БД
function getDBConnection() {
    static $pdo = null;
    
    if ($pdo === null) {
        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ];
        
        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            die("Ошибка подключения к базе данных: " . $e->getMessage());
        }
    }
    
    return $pdo;
}

// Запуск сессии
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Проверка авторизации
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function getCurrentUser() {
    if (!isLoggedIn()) {
        return null;
    }
    
    $pdo = getDBConnection();
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    return $stmt->fetch();
}

function isAdmin() {
    $user = getCurrentUser();
    return $user && $user['role'] === 'admin';
}

function isLeader() {
    $user = getCurrentUser();
    return $user && $user['role'] === 'leader';
}

// Перенаправление
function redirect($url) {
    header("Location: " . $url);
    exit;
}

// Очистка данных
function cleanInput($data) {
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

// Генерация токена CSRF
function generateCSRFToken() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

// Проверка токена CSRF
function validateCSRFToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

// Вывод сообщений
function setFlashMessage($type, $message) {
    $_SESSION['flash'] = [
        'type' => $type,
        'message' => $message
    ];
}

function getFlashMessage() {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

// Форматирование даты
function formatDate($date) {
    return date('d.m.Y', strtotime($date));
}

// Получение активных фестивалей
function getActiveFestivals() {
    $pdo = getDBConnection();
    $stmt = $pdo->query("SELECT * FROM festivals WHERE is_active = 1 ORDER BY start_date ASC");
    return $stmt->fetchAll();
}

// Получение всех фестивалей
function getAllFestivals() {
    $pdo = getDBConnection();
    $stmt = $pdo->query("SELECT * FROM festivals ORDER BY start_date DESC");
    return $stmt->fetchAll();
}

// Получение заявки по ID
function getApplicationById($id) {
    $pdo = getDBConnection();
    $stmt = $pdo->prepare("SELECT * FROM applications WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}

// Получение заявок пользователя
function getUserApplications($userId) {
    $pdo = getDBConnection();
    $stmt = $pdo->prepare("
        SELECT a.*, f.name as festival_name 
        FROM applications a 
        JOIN festivals f ON a.festival_id = f.id 
        WHERE a.user_id = ? 
        ORDER BY a.created_at DESC
    ");
    $stmt->execute([$userId]);
    return $stmt->fetchAll();
}

// Получение участников коллектива
function getTeamMembers($applicationId) {
    $pdo = getDBConnection();
    $stmt = $pdo->prepare("SELECT * FROM team_members WHERE application_id = ?");
    $stmt->execute([$applicationId]);
    return $stmt->fetchAll();
}

// Получение танцевальных номеров
function getDanceNumbers($applicationId) {
    $pdo = getDBConnection();
    $stmt = $pdo->prepare("SELECT * FROM dance_numbers WHERE application_id = ?");
    $stmt->execute([$applicationId]);
    return $stmt->fetchAll();
}

// Поиск участников и коллективов
function searchParticipants($query) {
    $pdo = getDBConnection();
    $searchTerm = "%{$query}%";
    
    $stmt = $pdo->prepare("
        SELECT 
            a.id,
            a.type,
            a.participant_name,
            a.dance_style,
            a.team_name,
            a.status
        FROM applications a
        WHERE a.status IN ('pending', 'approved')
        AND (
            (a.type = 'individual' AND a.participant_name LIKE ?)
            OR (a.type = 'team' AND a.team_name LIKE ?)
        )
        ORDER BY a.created_at DESC
    ");
    $stmt->execute([$searchTerm, $searchTerm]);
    return $stmt->fetchAll();
}

// Статистика для админки
function getAdminStats() {
    $pdo = getDBConnection();
    
    $stats = [];
    
    // Всего заявок
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM applications");
    $stats['total_applications'] = $stmt->fetch()['count'];
    
    // Новых заявок (pending)
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM applications WHERE status = 'pending'");
    $stats['pending_applications'] = $stmt->fetch()['count'];
    
    // Активных фестивалей
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM festivals WHERE is_active = 1");
    $stats['active_festivals'] = $stmt->fetch()['count'];
    
    // Принятых заявок
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM applications WHERE status = 'approved'");
    $stats['approved_applications'] = $stmt->fetch()['count'];
    
    return $stats;
}
