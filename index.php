<?php
require_once __DIR__ . '/config/config.php';

// Si está autenticado, ir al dashboard
if (isset($_SESSION['usuario_id'])) {
    header('Location: ' . SITE_URL . 'pages/dashboard.php');
    exit();
}

// Si no, ir al login
header('Location: ' . SITE_URL . 'pages/login.php');
exit();
?>
