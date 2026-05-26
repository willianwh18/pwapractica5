<?php
$titulo_pagina = 'Gestión de Tareas';
require_once __DIR__ . '/../includes/header.php';
verificar_autenticacion();

$filtro_estado = isset($_GET['estado']) ? $_GET['estado'] : '';
$filtro_proyecto = isset($_GET['proyecto']) ? $_GET['proyecto'] : '';

// Obtener tareas según el rol
if ($_SESSION['rol_id'] == ROL_MIEMBRO) {
    // Miembro solo ve sus tareas
    $tareas = obtener_tareas(['usuario_id' => $_SESSION['usuario_id']]);
} elseif ($_SESSION['rol_id'] == ROL_GERENTE) {
    // Gerente ve tareas de su proyecto
    $tareas = obtener_tareas();
} else {
    // Admin ve todas
    $tareas = obtener_tareas();
}

// Aplicar filtros
if ($filtro_estado) {
    $tareas = array_filter($tareas, fn($t) => $t['estado'] == $filtro_estado);
}
if ($filtro_proyecto) {
    $tareas = array_filter($tareas, fn($t) => $t['proyecto_id'] == $filtro_proyecto);
}

$proyectos = obtener_proyectos();

$error = '';
$exito = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['accion'])) {
    if ($_POST['accion'] == 'crear' && $_SESSION['rol_id'] != ROL_MIEMBRO) {
        $titulo = sanitizar($_POST['titulo']);
        $descripcion = sanitizar($_POST['descripcion']);
        $usuario_id = sanitizar($_POST['usuario_id']);
        $proyecto_id = sanitizar($_POST['proyecto_id']);
        $prioridad = sanitizar($_POST['prioridad']);
        $fecha_vencimiento = sanitizar($_POST['fecha_vencimiento']);
        
        if (crear_tarea($titulo, $descripcion, $usuario_id, $proyecto_id, $prioridad, $fecha_vencimiento)) {
            $exito = 'Tarea creada exitosamente';
        } else {
            $error = 'Error al crear la tarea';
        }
    }
}
?>

<div class="row mb-4">
    <div class="col-md-8">
        <h1><i class="bi bi-check-square"></i> Gestión de Tareas</h1>
    </div>
    <?php if ($_SESSION['rol_id'] != ROL_MIEMBRO): ?>
    <div class="col-md-4 text-end">
        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalCrearTarea">
            <i class="bi bi-plus-circle"></i> Nueva Tarea
        </button>
    </div>
    <?php endif; ?>
</div>

<?php if (!empty($error)): ?>
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    <?php echo $error; ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<?php if (!empty($exito)): ?>
<div class="alert alert-success alert-dismissible fade show" role="alert">
    <?php echo $exito; ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<div class="row mb-4">
    <div class="col-md-12">
        <form method="GET" class="row g-3">
            <div class="col-md-6">
                <label for="estado" class="form-label">Filtrar por Estado</label>
                <select class="form-select" id="estado" name="estado">
                    <option value="">Todos los estados</option>
                    <option value="Pendiente" <?php echo $filtro_estado == 'Pendiente' ? 'selected' : ''; ?>>Pendiente</option>
                    <option value="En proceso" <?php echo $filtro_estado == 'En proceso' ? 'selected' : ''; ?>>En proceso</option>
                    <option value="Completado" <?php echo $filtro_estado == 'Completado' ? 'selected' : ''; ?>>Completado</option>
                </select>
            </div>
            <?php if ($_SESSION['rol_id'] != ROL_MIEMBRO): ?>
            <div class="col-md-6">
                <label for="proyecto" class="form-label">Filtrar por Proyecto</label>
                <select class="form-select" id="proyecto" name="proyecto">
                    <option value="">Todos los proyectos</option>
                    <?php foreach ($proyectos as $proyecto): ?>
                    <option value="<?php echo $proyecto['id']; ?>" <?php echo $filtro_proyecto == $proyecto['id'] ? 'selected' : ''; ?>>
                        <?php echo $proyecto['nombre']; ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <?php endif; ?>
            <div class="col-md-12">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-funnel"></i> Filtrar
                </button>
                <a href="<?php echo SITE_URL; ?>pages/tareas.php" class="btn btn-secondary">
                    <i class="bi bi-arrow-clockwise"></i> Limpiar
                </a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <?php if (count($tareas) > 0): ?>
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>Título</th>
                        <th>Descripción</th>
                        <th>Proyecto</th>
                        <th>Asignado a</th>
                        <th>Estado</th>
                        <th>Prioridad</th>
                        <th>Vencimiento</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($tareas as $tarea): ?>
                    <tr>
                        <td><strong><?php echo $tarea['titulo']; ?></strong></td>
                        <td><?php echo substr($tarea['descripcion'], 0, 30) . (strlen($tarea['descripcion']) > 30 ? '...' : ''); ?></td>
                        <td><?php echo $tarea['proyecto_nombre']; ?></td>
                        <td><?php echo $tarea['usuario_nombre']; ?></td>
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
                        <td><?php echo $tarea['fecha_vencimiento'] ? date('d/m/Y', strtotime($tarea['fecha_vencimiento'])) : 'N/A'; ?></td>
                        <td>
                            <?php if ($_SESSION['rol_id'] != ROL_MIEMBRO || $tarea['usuario_id'] == $_SESSION['usuario_id']): ?>
                            <button class="btn btn-sm btn-info" onclick="editarTarea(<?php echo $tarea['id']; ?>)">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <?php endif; ?>
                            <?php if ($_SESSION['rol_id'] == ROL_ADMIN || $_SESSION['rol_id'] == ROL_GERENTE): ?>
                            <button class="btn btn-sm btn-danger" onclick="eliminarTarea(<?php echo $tarea['id']; ?>)">
                                <i class="bi bi-trash"></i>
                            </button>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php else: ?>
        <p class="text-muted text-center py-5">No hay tareas que coincidan con los filtros</p>
        <?php endif; ?>
    </div>
</div>

<!-- Modal crear tarea -->
<div class="modal fade" id="modalCrearTarea" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-plus-circle"></i> Nueva Tarea</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="accion" value="crear">
                    
                    <div class="mb-3">
                        <label for="titulo" class="form-label">Título</label>
                        <input type="text" class="form-control" id="titulo" name="titulo" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="descripcion" class="form-label">Descripción</label>
                        <textarea class="form-control" id="descripcion" name="descripcion" rows="3"></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label for="usuario_id" class="form-label">Asignar a</label>
                        <select class="form-select" id="usuario_id" name="usuario_id" required>
                            <option value="">Selecciona un usuario</option>
                            <?php 
                            $usuarios = obtener_usuarios();
                            foreach ($usuarios as $usuario):
                                if ($usuario['rol_id'] == ROL_MIEMBRO || $usuario['rol_id'] == ROL_GERENTE):
                            ?>
                            <option value="<?php echo $usuario['id']; ?>">
                                <?php echo $usuario['nombre']; ?>
                            </option>
                            <?php 
                                endif;
                            endforeach; 
                            ?>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="proyecto_id" class="form-label">Proyecto</label>
                        <select class="form-select" id="proyecto_id" name="proyecto_id" required>
                            <option value="">Selecciona un proyecto</option>
                            <?php foreach ($proyectos as $proyecto): ?>
                            <option value="<?php echo $proyecto['id']; ?>">
                                <?php echo $proyecto['nombre']; ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="prioridad" class="form-label">Prioridad</label>
                        <select class="form-select" id="prioridad" name="prioridad">
                            <option value="Baja">Baja</option>
                            <option value="Normal" selected>Normal</option>
                            <option value="Alta">Alta</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="fecha_vencimiento" class="form-label">Fecha de Vencimiento</label>
                        <input type="date" class="form-control" id="fecha_vencimiento" name="fecha_vencimiento">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-plus"></i> Crear Tarea
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php
require_once __DIR__ . '/../includes/footer.php';
?>
