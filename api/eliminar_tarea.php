<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/funciones.php';

verificar_autenticacion();

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['tarea_id'])) {
    verificar_roles([ROL_ADMIN, ROL_GERENTE]);
    
    $tarea_id = sanitizar($_POST['tarea_id']);
    
    if (eliminar_tarea($tarea_id)) {
        enviar_json(true, 'Tarea eliminada exitosamente');
    } else {
        enviar_json(false, 'Error al eliminar la tarea');
    }
} else {
    enviar_json(false, 'Solicitud no válida');
}
?>
