<?php
/**
 * Страница выхода
 */

require_once SRC_PATH . '/middleware/Auth.php';

$auth = new Auth();
$auth->logout();

redirect('/');
