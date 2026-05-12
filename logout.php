<?php
require_once __DIR__ . '/includes/config.php';

logoutUser();
setMessage('success', 'You have been logged out successfully');
redirect('index.php');
?>
