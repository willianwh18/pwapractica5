<?php
$titulo_pagina = 'Gestión de Usuarios';
require_once __DIR__ . '/../includes/header.php';
verificar_rol(ROL_ADMIN);

$usuarios = obtener_usuarios();
$error = '';
$exito = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['accion'])) {
    if ($_POST['accion'] == 'crear') {
        $nombre = sanitizar($_POST['nombre']);
        $email = sanitizar($_POST['email']);
        $contraseña = sanitizar($_POST['contraseña']);
        $rol_id = sanitizar($_POST['rol_id']);
        
        if (crear_usuario($nombre, $email, $contraseña, $rol_id)) {
            $exito = 'Usuario creado exitosamente';
            $usuarios = obtener_usuarios();
        } else {
            $error = 'Error al crear el usuario';
        }
    }
}
?>

<div class="row mb-4">
    <div class="col-md-8">
        <h1><i class="bi bi-people"></i> Gestión de Usuarios</h1>
    </div>
    <div class="col-md-4 text-end">
        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalCrearUsuario">
            <i class="bi bi-person-plus"></i> Nuevo Usuario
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

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>Nombre</th>
                        <th>Email</th>
                        <th>Rol</th>
                        <th>Fecha Creación</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($usuarios as $usuario): ?>
                    <tr>
                        <td><strong><?php echo $usuario['nombre']; ?></strong></td>
                        <td><?php echo $usuario['email']; ?></td>
                        <td>
                            <span class="badge bg-primary">
                                <?php echo $usuario['rol_nombre']; ?>
                            </span>
                        </td>
                        <td><?php echo date('d/m/Y', strtotime($usuario['fecha_creacion'])); ?></td>
                        <td>
                            <button class="btn btn-sm btn-info" onclick="editarUsuario(<?php echo $usuario['id']; ?>)">
                                <i class="bi bi-pencil"></i> Editar
                            </button>
                            <?php if ($usuario['id'] != $_SESSION['usuario_id']): ?>
                            <button class="btn btn-sm btn-danger" onclick="eliminarUsuario(<?php echo $usuario['id']; ?>)">
                                <i class="bi bi-trash"></i> Eliminar
                            </button>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal crear usuario -->
<div class="modal fade" id="modalCrearUsuario" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-person-plus"></i> Nuevo Usuario</h5>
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
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="contraseña" class="form-label">Contraseña</label>
                        <input type="password" class="form-control" id="contraseña" name="contraseña" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="rol_id" class="form-label">Rol</label>
                        <select class="form-select" id="rol_id" name="rol_id" required>
                            <option value="<?php echo ROL_ADMIN; ?>">Administrador</option>
                            <option value="<?php echo ROL_GERENTE; ?>">Gerente de proyecto</option>
                            <option value="<?php echo ROL_MIEMBRO; ?>" selected>Miembro del equipo</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-plus"></i> Crear Usuario
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php
require_once __DIR__ . '/../includes/footer.php';
?>
