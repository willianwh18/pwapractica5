<?php
// Configuración de la base de datos
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASSWORD', '');
define('DB_NAME', 'gestion_tareas');

// Crear conexión
$conn = new mysqli(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME);

// Verificar conexión
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

// Establecer charset UTF-8
$conn->set_charset("utf8mb4");

// Definir roles
define('ROL_ADMIN', 1);
define('ROL_GERENTE', 2);
define('ROL_MIEMBRO', 3);

// Iniciar sesión si no está iniciada
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Variables de configuración
define('SITE_URL', 'http://localhost/pwapractica5/');
define('SITE_NAME', 'Gestión de Tareas');
?>
