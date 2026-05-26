<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/funciones.php';

verificar_roles([ROL_ADMIN, ROL_GERENTE]);

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['proyecto_id'])) {
    $proyecto_id = sanitizar($_POST['proyecto_id']);
    
    $sql = "DELETE FROM proyectos WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $proyecto_id);
    
    if ($stmt->execute()) {
        enviar_json(true, 'Proyecto eliminado exitosamente');
    } else {
        enviar_json(false, 'Error al eliminar el proyecto');
    }
} else {
    enviar_json(false, 'Solicitud no válida');
}
?>
