<?php
/**
 * Главный файл приложения (Front Controller)
 * PrimeTime Clone - Система управления мероприятиями
 */

// Базовые настройки
define('APP_ROOT', __DIR__);
define('PUBLIC_PATH', APP_ROOT . '/public');
define('SRC_PATH', APP_ROOT . '/src');

// Автозагрузка классов
spl_autoload_register(function ($class) {
    $paths = [
        SRC_PATH . '/models/',
        SRC_PATH . '/controllers/',
        SRC_PATH . '/services/',
        SRC_PATH . '/middleware/'
    ];
    
    foreach ($paths as $path) {
        $file = $path . $class . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

// Загрузка конфигурации
$config = require SRC_PATH . '/../config/config.php';

// Настройка отображения ошибок
if ($config['app']['debug']) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}

// Настройка временной зоны
date_default_timezone_set($config['app']['timezone']);

// Подключение к базе данных
require_once SRC_PATH . '/models/Database.php';

// Инициализация сессии
session_name($config['session']['name']);
ini_set('session.cookie_httponly', $config['session']['httponly'] ? '1' : '0');
ini_set('session.gc_maxlifetime', $config['session']['lifetime']);
session_start();

// Функции-помощники
function redirect($url) {
    header("Location: {$url}");
    exit;
}

function view($template, $data = []) {
    extract($data);
    include PUBLIC_PATH . '/views/' . $template . '.php';
}

function jsonResponse($data, $statusCode = 200) {
    http_response_code($statusCode);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

function auth() {
    static $auth = null;
    if ($auth === null) {
        $auth = new Auth();
    }
    return $auth;
}

function currentUser() {
    return auth()->user();
}

function isLoggedIn() {
    return auth()->check();
}

function hasRole($roles) {
    return auth()->hasRole($roles);
}

function requireAuth() {
    if (!isLoggedIn()) {
        redirect('/login.php');
    }
}

function requireRole($roles) {
    requireAuth();
    if (!hasRole($roles)) {
        http_response_code(403);
        die('Доступ запрещен');
    }
}

function csrfToken() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verifyCsrfToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

function sanitize($input) {
    if (is_array($input)) {
        return array_map('sanitize', $input);
    }
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

function flash($type = null, $message = null) {
    if ($type === null) {
        $flashes = [];
        foreach (['success', 'error', 'warning', 'info'] as $t) {
            if (isset($_SESSION['flash'][$t])) {
                $flashes[$t] = $_SESSION['flash'][$t];
                unset($_SESSION['flash'][$t]);
            }
        }
        return $flashes;
    }
    
    if ($message !== null) {
        $_SESSION['flash'][$type] = $message;
    }
}

function formatDate($date, $format = 'd.m.Y') {
    if (!$date) return '';
    return date($format, strtotime($date));
}

function formatDateTime($datetime, $format = 'd.m.Y H:i') {
    if (!$datetime) return '';
    return date($format, strtotime($datetime));
}

function asset($path) {
    return '/public/' . ltrim($path, '/');
}

function url($path = '') {
    $config = require SRC_PATH . '/../config/config.php';
    return rtrim($config['app']['url'], '/') . '/' . ltrim($path, '/');
}

// Маршрутизация
$requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$scriptName = parse_url($_SERVER['SCRIPT_NAME'], PHP_URL_PATH);

// Убираем базовый путь если скрипт в поддиректории
if (strpos($requestUri, $scriptName) === 0) {
    $requestUri = substr($requestUri, strlen($scriptName));
}
$requestUri = strtok($requestUri, '?') ?: '/';

// Простой роутинг
$routes = [
    '/' => 'index.php',
    '/events' => 'events/index.php',
    '/events/view' => 'events/view.php',
    '/events/create' => 'events/create.php',
    '/events/edit' => 'events/edit.php',
    '/applications' => 'applications/index.php',
    '/applications/create' => 'applications/create.php',
    '/applications/view' => 'applications/view.php',
    '/schedule' => 'schedule/index.php',
    '/results' => 'results/index.php',
    '/diplomas' => 'diplomas/index.php',
    '/diplomas/verify' => 'diplomas/verify.php',
    '/judges' => 'judges/index.php',
    '/scores' => 'scores/index.php',
    '/login' => 'auth/login.php',
    '/logout' => 'auth/logout.php',
    '/register' => 'auth/register.php',
    '/profile' => 'profile/index.php',
    '/admin' => 'admin/dashboard.php',
    '/api/events' => 'api/events.php',
    '/api/applications' => 'api/applications.php',
    '/api/results' => 'api/results.php',
    '/api/scores' => 'api/scores.php'
];

// Поиск подходящего маршрута
$page = '404.php';
foreach ($routes as $route => $file) {
    if (strpos($requestUri, rtrim($route, '/')) === 0 || $requestUri === $route) {
        $page = $file;
        break;
    }
}

// Проверка существования файла страницы
$pagePath = PUBLIC_PATH . '/pages/' . $page;
if (!file_exists($pagePath)) {
    $pagePath = PUBLIC_PATH . '/pages/404.php';
}

// Включение страницы
include $pagePath;
