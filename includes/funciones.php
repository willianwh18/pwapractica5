<?php
require_once __DIR__ . '/../config/config.php';

// Función para verificar si el usuario está autenticado
function verificar_autenticacion() {
    if (!isset($_SESSION['usuario_id'])) {
        header('Location: ' . SITE_URL . 'pages/login.php');
        exit();
    }
}

// Función para verificar rol del usuario
function verificar_rol($rol_requerido) {
    verificar_autenticacion();
    if ($_SESSION['rol_id'] != $rol_requerido) {
        header('Location: ' . SITE_URL . 'pages/acceso_denegado.php');
        exit();
    }
}

// Función para verificar si el usuario tiene al menos un rol
function verificar_roles($roles_permitidos) {
    verificar_autenticacion();
    if (!in_array($_SESSION['rol_id'], $roles_permitidos)) {
        header('Location: ' . SITE_URL . 'pages/acceso_denegado.php');
        exit();
    }
}

// Función para obtener información del usuario
function obtener_usuario($usuario_id) {
    global $conn;
    $sql = "SELECT u.*, r.rol_nombre FROM usuarios u 
            JOIN roles r ON u.rol_id = r.rol_id 
            WHERE u.id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $usuario_id);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}

// Función para obtener todas las tareas
function obtener_tareas($filtros = []) {
    global $conn;
    $sql = "SELECT t.*, u.nombre as usuario_nombre, p.nombre as proyecto_nombre 
            FROM tareas t 
            JOIN usuarios u ON t.usuario_id = u.id 
            JOIN proyectos p ON t.proyecto_id = p.id 
            WHERE 1=1";
    
    if (isset($filtros['usuario_id'])) {
        $sql .= " AND t.usuario_id = " . (int)$filtros['usuario_id'];
    }
    if (isset($filtros['estado'])) {
        $sql .= " AND t.estado = '" . $conn->real_escape_string($filtros['estado']) . "'";
    }
    if (isset($filtros['proyecto_id'])) {
        $sql .= " AND t.proyecto_id = " . (int)$filtros['proyecto_id'];
    }
    
    $sql .= " ORDER BY t.fecha_creacion DESC";
    
    return $conn->query($sql)->fetch_all(MYSQLI_ASSOC);
}

// Función para crear una tarea
function crear_tarea($titulo, $descripcion, $usuario_id, $proyecto_id, $prioridad = 'Normal', $fecha_vencimiento = null) {
    global $conn;
    $sql = "INSERT INTO tareas (titulo, descripcion, usuario_id, proyecto_id, prioridad, fecha_vencimiento, estado) 
            VALUES (?, ?, ?, ?, ?, ?, 'Pendiente')";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssiiss", $titulo, $descripcion, $usuario_id, $proyecto_id, $prioridad, $fecha_vencimiento);
    return $stmt->execute();
}

// Función para actualizar estado de tarea
function actualizar_tarea($tarea_id, $estado) {
    global $conn;
    $sql = "UPDATE tareas SET estado = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("si", $estado, $tarea_id);
    return $stmt->execute();
}

// Función para eliminar una tarea
function eliminar_tarea($tarea_id) {
    global $conn;
    $sql = "DELETE FROM tareas WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $tarea_id);
    return $stmt->execute();
}

// Función para obtener todos los usuarios
function obtener_usuarios() {
    global $conn;
    $sql = "SELECT u.*, r.rol_nombre FROM usuarios u 
            JOIN roles r ON u.rol_id = r.rol_id 
            ORDER BY u.nombre";
    return $conn->query($sql)->fetch_all(MYSQLI_ASSOC);
}

// Función para crear usuario
function crear_usuario($nombre, $email, $contraseña, $rol_id) {
    global $conn;
    $contraseña_hash = password_hash($contraseña, PASSWORD_BCRYPT);
    $sql = "INSERT INTO usuarios (nombre, email, contraseña, rol_id) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssi", $nombre, $email, $contraseña_hash, $rol_id);
    return $stmt->execute();
}

// Función para obtener proyectos
function obtener_proyectos($filtro_gerente = null) {
    global $conn;
    $sql = "SELECT p.*, u.nombre as gerente_nombre FROM proyectos p 
            JOIN usuarios u ON p.gerente_id = u.id";
    
    if ($filtro_gerente) {
        $sql .= " WHERE p.gerente_id = " . (int)$filtro_gerente;
    }
    
    $sql .= " ORDER BY p.fecha_creacion DESC";
    return $conn->query($sql)->fetch_all(MYSQLI_ASSOC);
}

// Función para crear proyecto
function crear_proyecto($nombre, $descripcion, $gerente_id) {
    global $conn;
    $sql = "INSERT INTO proyectos (nombre, descripcion, gerente_id) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssi", $nombre, $descripcion, $gerente_id);
    return $stmt->execute();
}

// Función para validar email
function validar_email($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

// Función para sanitizar entrada
function sanitizar($data) {
    global $conn;
    return $conn->real_escape_string(htmlspecialchars($data));
}

// Función para enviar respuesta JSON
function enviar_json($resultado, $mensaje = '', $datos = []) {
    header('Content-Type: application/json');
    echo json_encode([
        'resultado' => $resultado,
        'mensaje' => $mensaje,
        'datos' => $datos
    ]);
    exit();
}
?>
