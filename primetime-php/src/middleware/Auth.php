<?php
/**
 * Класс аутентификации и авторизации
 */

require_once __DIR__ . '/../models/User.php';

class Auth {
    private $userModel;
    private $config;

    public function __construct() {
        $this->userModel = new User();
        $this->config = require __DIR__ . '/../../config/config.php';
        
        // Настройка сессии
        if (session_status() === PHP_SESSION_NONE) {
            session_name($this->config['session']['name']);
            ini_set('session.cookie_httponly', $this->config['session']['httponly'] ? '1' : '0');
            ini_set('session.cookie_secure', $this->config['session']['secure'] ? '1' : '0');
            ini_set('session.gc_maxlifetime', $this->config['session']['lifetime']);
            session_start();
        }
    }

    /**
     * Вход пользователя
     */
    public function login($email, $password, $remember = false) {
        $user = $this->userModel->verifyPassword($email, $password);
        
        if (!$user) {
            return ['success' => false, 'message' => 'Неверный email или пароль'];
        }

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_role'] = $user['role'];
        $_SESSION['user_name'] = $user['first_name'] . ' ' . $user['last_name'];
        $_SESSION['login_time'] = time();

        // Токен для remember me
        if ($remember) {
            $token = bin2hex(random_bytes(32));
            setcookie('remember_token', $token, time() + (86400 * 30), '/', '', false, true);
            // Здесь можно сохранить токен в базу данных для дополнительной безопасности
        }

        // Логирование входа
        $this->logActivity($user['id'], 'login');

        return ['success' => true, 'user' => $user];
    }

    /**
     * Выход пользователя
     */
    public function logout() {
        if (isset($_SESSION['user_id'])) {
            $this->logActivity($_SESSION['user_id'], 'logout');
        }

        session_unset();
        session_destroy();
        setcookie('remember_token', '', time() - 3600, '/');
        
        return true;
    }

    /**
     * Проверка авторизации
     */
    public function check() {
        if (!isset($_SESSION['user_id'])) {
            // Проверка remember me
            if (isset($_COOKIE['remember_token'])) {
                // Здесь можно реализовать автоматический вход по токену
                return false;
            }
            return false;
        }

        // Проверка времени сессии
        if (time() - $_SESSION['login_time'] > $this->config['session']['lifetime']) {
            $this->logout();
            return false;
        }

        // Продление сессии
        $_SESSION['login_time'] = time();

        return true;
    }

    /**
     * Получение текущего пользователя
     */
    public function user() {
        if (!$this->check()) {
            return null;
        }

        return $this->userModel->findById($_SESSION['user_id']);
    }

    /**
     * Проверка роли пользователя
     */
    public function hasRole($roles) {
        if (!is_array($roles)) {
            $roles = [$roles];
        }

        if (!isset($_SESSION['user_role'])) {
            return false;
        }

        return in_array($_SESSION['user_role'], $roles);
    }

    /**
     * Проверка прав доступа
     */
    public function can($permission) {
        if (!$this->check()) {
            return false;
        }

        $rolePermissions = [
            'admin' => ['*'],
            'organizer' => ['events.create', 'events.edit', 'applications.view', 'schedule.manage', 'results.view'],
            'judge' => ['scores.add', 'results.view'],
            'participant' => ['applications.create', 'applications.view', 'results.view']
        ];

        $userRole = $_SESSION['user_role'];
        
        if (in_array('*', $rolePermissions[$userRole] ?? [])) {
            return true;
        }

        return in_array($permission, $rolePermissions[$userRole] ?? []);
    }

    /**
     * Регистрация нового пользователя
     */
    public function register($data) {
        // Валидация
        if (empty($data['email']) || empty($data['password']) || 
            empty($data['first_name']) || empty($data['last_name'])) {
            return ['success' => false, 'message' => 'Все обязательные поля должны быть заполнены'];
        }

        // Проверка email на уникальность
        if ($this->userModel->findByEmail($data['email'])) {
            return ['success' => false, 'message' => 'Пользователь с таким email уже существует'];
        }

        // Проверка сложности пароля
        if (strlen($data['password']) < $this->config['security']['password_min_length']) {
            return ['success' => false, 'message' => 'Пароль должен содержать минимум ' . 
                    $this->config['security']['password_min_length'] . ' символов'];
        }

        try {
            $userId = $this->userModel->create($data);
            
            if ($userId) {
                $this->logActivity($userId, 'register');
                return ['success' => true, 'user_id' => $userId];
            }

            return ['success' => false, 'message' => 'Ошибка при регистрации'];
        } catch (Exception $e) {
            error_log('Registration error: ' . $e->getMessage());
            return ['success' => false, 'message' => 'Произошла ошибка при регистрации'];
        }
    }

    /**
     * Логирование активности
     */
    private function logActivity($userId, $action, $entityType = null, $entityId = null) {
        $db = Database::getInstance();
        
        try {
            $db->insert('activity_logs', [
                'user_id' => $userId,
                'action' => $action,
                'entity_type' => $entityType,
                'entity_id' => $entityId,
                'ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
                'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? null
            ]);
        } catch (Exception $e) {
            error_log('Activity logging error: ' . $e->getMessage());
        }
    }

    /**
     * Получение ID текущего пользователя
     */
    public function id() {
        return $_SESSION['user_id'] ?? null;
    }

    /**
     * Получение роли текущего пользователя
     */
    public function role() {
        return $_SESSION['user_role'] ?? null;
    }
}
