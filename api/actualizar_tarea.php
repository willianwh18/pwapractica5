<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/funciones.php';

verificar_autenticacion();

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['tarea_id'])) {
    $tarea_id = sanitizar($_POST['tarea_id']);
    $estado = sanitizar($_POST['estado']);
    
    // Validar estado
    $estados_permitidos = ['Pendiente', 'En proceso', 'Completado'];
    if (!in_array($estado, $estados_permitidos)) {
        enviar_json(false, 'Estado no válido');
    }
    
    if (actualizar_tarea($tarea_id, $estado)) {
        enviar_json(true, 'Tarea actualizada exitosamente');
    } else {
        enviar_json(false, 'Error al actualizar la tarea');
    }
} else {
    enviar_json(false, 'Solicitud no válida');
}
?>
