<?php
/**
 * Конфигурация базы данных и приложения
 */

return [
    // Настройки базы данных
    'database' => [
        'host' => getenv('DB_HOST') ?: 'localhost',
        'port' => getenv('DB_PORT') ?: '3306',
        'name' => getenv('DB_NAME') ?: 'primetime_db',
        'user' => getenv('DB_USER') ?: 'root',
        'password' => getenv('DB_PASSWORD') ?: '',
        'charset' => 'utf8mb4',
        'collation' => 'utf8mb4_unicode_ci'
    ],

    // Настройки приложения
    'app' => [
        'name' => 'PrimeTime Clone',
        'url' => getenv('APP_URL') ?: 'http://localhost',
        'debug' => getenv('APP_DEBUG') ?: false,
        'timezone' => 'Europe/Moscow',
        'locale' => 'ru_RU'
    ],

    // Настройки сессии
    'session' => [
        'name' => 'PRIMETIME_SESSION',
        'lifetime' => 7200, // 2 часа
        'path' => '/',
        'domain' => '',
        'secure' => false,
        'httponly' => true
    ],

    // Настройки загрузки файлов
    'upload' => [
        'max_size' => 10485760, // 10MB
        'allowed_types' => ['pdf', 'doc', 'docx', 'jpg', 'jpeg', 'png', 'mp3', 'wav', 'mp4'],
        'paths' => [
            'documents' => __DIR__ . '/../public/uploads/documents',
            'diplomas' => __DIR__ . '/../public/uploads/diplomas',
            'phonograms' => __DIR__ . '/../public/uploads/phonograms',
            'avatars' => __DIR__ . '/../public/uploads/avatars'
        ]
    ],

    // Настройки безопасности
    'security' => [
        'password_min_length' => 8,
        'token_lifetime' => 3600, // 1 час
        'max_login_attempts' => 5,
        'lockout_time' => 900 // 15 минут
    ],

    // Роли пользователей
    'roles' => [
        'admin' => 1,
        'organizer' => 2,
        'judge' => 3,
        'participant' => 4
    ]
];
