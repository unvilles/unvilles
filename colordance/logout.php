<?php
/**
 * Страница выхода
 */

require_once 'includes/config.php';
startSession();

logActivity('logout', 'user', $_SESSION['user_id'] ?? null, "Выход из системы");

// Очистка сессии
$_SESSION = array();

if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

session_destroy();

header('Location: ' . SITE_URL . '/index.php');
exit;
?>
