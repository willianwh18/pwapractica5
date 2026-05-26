<?php
$titulo_pagina = 'Gestión de Proyectos';
require_once __DIR__ . '/../includes/header.php';
verificar_roles([ROL_ADMIN, ROL_GERENTE]);

$proyectos = obtener_proyectos();
$error = '';
$exito = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['accion'])) {
    if ($_POST['accion'] == 'crear') {
        $nombre = sanitizar($_POST['nombre']);
        $descripcion = sanitizar($_POST['descripcion']);
        $gerente_id = ($_SESSION['rol_id'] == ROL_GERENTE) ? $_SESSION['usuario_id'] : sanitizar($_POST['gerente_id']);
        
        if (crear_proyecto($nombre, $descripcion, $gerente_id)) {
            $exito = 'Proyecto creado exitosamente';
            $proyectos = obtener_proyectos();
        } else {
            $error = 'Error al crear el proyecto';
        }
    }
}
?>

<div class="row mb-4">
    <div class="col-md-8">
        <h1><i class="bi bi-folder"></i> Gestión de Proyectos</h1>
    </div>
    <div class="col-md-4 text-end">
        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalCrearProyecto">
            <i class="bi bi-plus-circle"></i> Nuevo Proyecto
        </button>
    </div>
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

<div class="row">
    <?php if (count($proyectos) > 0): ?>
        <?php foreach ($proyectos as $proyecto): ?>
        <div class="col-md-6 mb-4">
            <div class="card h-100">
                <div class="card-body">
                    <h5 class="card-title"><?php echo $proyecto['nombre']; ?></h5>
                    <p class="card-text text-muted"><?php echo $proyecto['descripcion']; ?></p>
                    <p class="card-text">
                        <small><strong>Gerente:</strong> <?php echo $proyecto['gerente_nombre']; ?></small><br>
                        <small><strong>Estado:</strong> 
                            <span class="badge bg-success"><?php echo $proyecto['estado']; ?></span>
                        </small><br>
                        <small><strong>Creado:</strong> <?php echo date('d/m/Y', strtotime($proyecto['fecha_creacion'])); ?></small>
                    </p>
                </div>
                <div class="card-footer bg-light">
                    <button class="btn btn-sm btn-info" onclick="editarProyecto(<?php echo $proyecto['id']; ?>)">
                        <i class="bi bi-pencil"></i> Editar
                    </button>
                    <button class="btn btn-sm btn-danger" onclick="eliminarProyecto(<?php echo $proyecto['id']; ?>)">
                        <i class="bi bi-trash"></i> Eliminar
                    </button>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    <?php else: ?>
    <div class="col-md-12">
        <p class="text-muted text-center py-5">No hay proyectos creados</p>
    </div>
    <?php endif; ?>
</div>

<!-- Modal crear proyecto -->
<div class="modal fade" id="modalCrearProyecto" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-plus-circle"></i> Nuevo Proyecto</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="accion" value="crear">
                    
                    <div class="mb-3">
                        <label for="nombre" class="form-label">Nombre</label>
                        <input type="text" class="form-control" id="nombre" name="nombre" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="descripcion" class="form-label">Descripción</label>
                        <textarea class="form-control" id="descripcion" name="descripcion" rows="3"></textarea>
                    </div>
                    
                    <?php if ($_SESSION['rol_id'] == ROL_ADMIN): ?>
                    <div class="mb-3">
                        <label for="gerente_id" class="form-label">Gerente del Proyecto</label>
                        <select class="form-select" id="gerente_id" name="gerente_id" required>
                            <option value="">Selecciona un gerente</option>
                            <?php 
                            $usuarios = obtener_usuarios();
                            foreach ($usuarios as $usuario):
                                if ($usuario['rol_id'] == ROL_GERENTE || $usuario['rol_id'] == ROL_ADMIN):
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
                    <?php endif; ?>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-plus"></i> Crear Proyecto
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php
require_once __DIR__ . '/../includes/footer.php';
?>
