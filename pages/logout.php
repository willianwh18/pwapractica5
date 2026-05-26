<?php
require_once __DIR__ . '/../config/config.php';

session_destroy();
header('Location: ' . SITE_URL . 'pages/login.php');
exit();
?>
