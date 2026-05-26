<?php
$titulo_pagina = 'Mi Perfil';
require_once __DIR__ . '/../includes/header.php';
verificar_autenticacion();

$usuario = obtener_usuario($_SESSION['usuario_id']);
$error = '';
$exito = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = sanitizar($_POST['nombre']);
    $email = sanitizar($_POST['email']);
    
    $sql = "UPDATE usuarios SET nombre = ?, email = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssi", $nombre, $email, $_SESSION['usuario_id']);
    
    if ($stmt->execute()) {
        $exito = 'Perfil actualizado exitosamente';
        $_SESSION['usuario_nombre'] = $nombre;
        $usuario = obtener_usuario($_SESSION['usuario_id']);
    } else {
        $error = 'Error al actualizar el perfil';
    }
}
?>

<div class="row">
    <div class="col-md-6 offset-md-3">
        <h1 class="mb-4"><i class="bi bi-person-circle"></i> Mi Perfil</h1>
        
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
                <form method="POST">
                    <div class="mb-3">
                        <label for="nombre" class="form-label">Nombre</label>
                        <input type="text" class="form-control" id="nombre" name="nombre" 
                               value="<?php echo $usuario['nombre']; ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email" 
                               value="<?php echo $usuario['email']; ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="rol" class="form-label">Rol</label>
                        <input type="text" class="form-control" id="rol" 
                               value="<?php echo $usuario['rol_nombre']; ?>" disabled>
                    </div>
                    
                    <div class="mb-3">
                        <label for="fecha_creacion" class="form-label">Miembro desde</label>
                        <input type="text" class="form-control" id="fecha_creacion" 
                               value="<?php echo date('d/m/Y', strtotime($usuario['fecha_creacion'])); ?>" disabled>
                    </div>
                    
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-save"></i> Guardar Cambios
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php
require_once __DIR__ . '/../includes/footer.php';
?>
