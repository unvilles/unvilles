<?php
/**
 * logout.php - Выход из системы
 */
require_once 'config.php';

// Завершение сессии
session_destroy();

// Редирект на главную
header('Location: index.php');
exit;
