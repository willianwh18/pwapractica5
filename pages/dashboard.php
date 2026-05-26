<?php
$titulo_pagina = 'Dashboard';
require_once __DIR__ . '/../includes/header.php';
verificar_autenticacion();

// Obtener estadísticas
$tareas = obtener_tareas();
$usuarios = obtener_usuarios();
$proyectos = obtener_proyectos();

$total_tareas = count($tareas);
$tareas_pendientes = count(array_filter($tareas, fn($t) => $t['estado'] == 'Pendiente'));
$tareas_proceso = count(array_filter($tareas, fn($t) => $t['estado'] == 'En proceso'));
$tareas_completadas = count(array_filter($tareas, fn($t) => $t['estado'] == 'Completado'));

// Si es miembro, obtener solo sus tareas
if ($_SESSION['rol_id'] == ROL_MIEMBRO) {
    $tareas = obtener_tareas(['usuario_id' => $_SESSION['usuario_id']]);
}
?>

<div class="row mb-4">
    <div class="col-md-12">
        <h1 class="mb-4"><i class="bi bi-speedometer2"></i> Dashboard</h1>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-3">
        <div class="card text-white bg-primary">
            <div class="card-body">
                <h5 class="card-title">Tareas Totales</h5>
                <h2><?php echo count($tareas); ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-warning">
            <div class="card-body">
                <h5 class="card-title">Pendientes</h5>
                <h2><?php echo count(array_filter($tareas, fn($t) => $t['estado'] == 'Pendiente')); ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-info">
            <div class="card-body">
                <h5 class="card-title">En Proceso</h5>
                <h2><?php echo count(array_filter($tareas, fn($t) => $t['estado'] == 'En proceso')); ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-success">
            <div class="card-body">
                <h5 class="card-title">Completadas</h5>
                <h2><?php echo count(array_filter($tareas, fn($t) => $t['estado'] == 'Completado')); ?></h2>
            </div>
        </div>
    </div>
</div>

<?php if ($_SESSION['rol_id'] != ROL_MIEMBRO): ?>
<div class="row mb-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title"><i class="bi bi-people"></i> Total de Usuarios</h5>
                <h2><?php echo count($usuarios); ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title"><i class="bi bi-folder"></i> Total de Proyectos</h5>
                <h2><?php echo count($proyectos); ?></h2>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0"><i class="bi bi-list-task"></i> Mis Tareas Recientes</h5>
    </div>
    <div class="card-body">
        <?php if (count($tareas) > 0): ?>
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>Título</th>
                        <th>Proyecto</th>
                        <th>Estado</th>
                        <th>Prioridad</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach (array_slice($tareas, 0, 5) as $tarea): ?>
                    <tr>
                        <td><?php echo $tarea['titulo']; ?></td>
                        <td><?php echo $tarea['proyecto_nombre']; ?></td>
                        <td>
                            <span class="badge bg-<?php 
                                echo ($tarea['estado'] == 'Pendiente') ? 'warning' : 
                                     (($tarea['estado'] == 'En proceso') ? 'info' : 'success');
                            ?>">
                                <?php echo $tarea['estado']; ?>
                            </span>
                        </td>
                        <td>
                            <span class="badge bg-<?php 
                                echo ($tarea['prioridad'] == 'Alta') ? 'danger' : 
                                     (($tarea['prioridad'] == 'Normal') ? 'secondary' : 'success');
                            ?>">
                                <?php echo $tarea['prioridad']; ?>
                            </span>
                        </td>
                        <td>
                            <a href="<?php echo SITE_URL; ?>pages/tareas.php" class="btn btn-sm btn-primary">
                                <i class="bi bi-eye"></i> Ver
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php else: ?>
        <p class="text-muted">No hay tareas asignadas</p>
        <?php endif; ?>
    </div>
</div>

<?php
require_once __DIR__ . '/../includes/footer.php';
?>
