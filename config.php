<?php
/**
 * Конфигурационный файл для подключения к базе данных
 */

// Параметры подключения к БД
define('DB_HOST', 'localhost');
define('DB_NAME', 'colordance_db');
define('DB_USER', 'root');
define('DB_PASS', '');

// Создание PDO подключения
try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );
} catch (PDOException $e) {
    die("Ошибка подключения к базе данных: " . $e->getMessage());
}

// Запуск сессии
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Функция для проверки авторизации
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Функция для получения текущей роли пользователя
function getUserRole() {
    return $_SESSION['user_role'] ?? null;
}

// Функция для проверки роли администратора
function isAdmin() {
    return getUserRole() === 'admin';
}

// Функция для защиты от XSS
function e($string) {
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}
