<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/funciones.php';

verificar_rol(ROL_ADMIN);

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['usuario_id'])) {
    $usuario_id = sanitizar($_POST['usuario_id']);
    
    // No permitir eliminar al admin actual
    if ($usuario_id == $_SESSION['usuario_id']) {
        enviar_json(false, 'No puedes eliminar tu propia cuenta');
    }
    
    $sql = "DELETE FROM usuarios WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $usuario_id);
    
    if ($stmt->execute()) {
        enviar_json(true, 'Usuario eliminado exitosamente');
    } else {
        enviar_json(false, 'Error al eliminar el usuario');
    }
} else {
    enviar_json(false, 'Solicitud no válida');
}
?>
