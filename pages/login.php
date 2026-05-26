<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/funciones.php';

// Si ya está autenticado, redirigir
if (isset($_SESSION['usuario_id'])) {
    header('Location: ' . SITE_URL . 'pages/dashboard.php');
    exit();
}

$error = '';
$exito = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['accion']) && $_POST['accion'] == 'login') {
        $email = sanitizar($_POST['email']);
        $contraseña = sanitizar($_POST['contraseña']);
        
        $sql = "SELECT u.*, r.rol_nombre FROM usuarios u 
                JOIN roles r ON u.rol_id = r.rol_id 
                WHERE u.email = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $resultado = $stmt->get_result()->fetch_assoc();
        
        if ($resultado && password_verify($contraseña, $resultado['contraseña'])) {
            $_SESSION['usuario_id'] = $resultado['id'];
            $_SESSION['rol_id'] = $resultado['rol_id'];
            $_SESSION['usuario_nombre'] = $resultado['nombre'];
            $_SESSION['usuario_email'] = $resultado['email'];
            
            header('Location: ' . SITE_URL . 'pages/dashboard.php');
            exit();
        } else {
            $error = 'Email o contraseña incorrectos';
        }
    } elseif (isset($_POST['accion']) && $_POST['accion'] == 'registro') {
        $nombre = sanitizar($_POST['nombre']);
        $email = sanitizar($_POST['email']);
        $contraseña = sanitizar($_POST['contraseña']);
        $confirmar = sanitizar($_POST['confirmar_contraseña']);
        
        // Validaciones
        if (empty($nombre) || empty($email) || empty($contraseña)) {
            $error = 'Todos los campos son requeridos';
        } elseif (!validar_email($email)) {
            $error = 'Email inválido';
        } elseif ($contraseña !== $confirmar) {
            $error = 'Las contraseñas no coinciden';
        } elseif (strlen($contraseña) < 6) {
            $error = 'La contraseña debe tener al menos 6 caracteres';
        } else {
            // Verificar si el email ya existe
            $sql = "SELECT id FROM usuarios WHERE email = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("s", $email);
            $stmt->execute();
            
            if ($stmt->get_result()->num_rows > 0) {
                $error = 'El email ya está registrado';
            } else {
                // Crear usuario como "Miembro del equipo" por defecto
                if (crear_usuario($nombre, $email, $contraseña, ROL_MIEMBRO)) {
                    $exito = 'Registro exitoso. Por favor, inicia sesión.';
                } else {
                    $error = 'Error al registrarse. Intenta de nuevo.';
                }
            }
        }
    }
}

$titulo_pagina = 'Login';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $titulo_pagina . ' - ' . SITE_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?php echo SITE_URL; ?>css/style.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card shadow-lg border-0">
                <div class="card-body p-5">
                    <h1 class="text-center mb-4">
                        <i class="bi bi-tasks"></i> <?php echo SITE_NAME; ?>
                    </h1>
                    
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
                    
                    <ul class="nav nav-tabs mb-4" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="login-tab" data-bs-toggle="tab" 
                                    data-bs-target="#login" type="button" role="tab">
                                <i class="bi bi-box-arrow-in-right"></i> Login
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="registro-tab" data-bs-toggle="tab" 
                                    data-bs-target="#registro" type="button" role="tab">
                                <i class="bi bi-person-plus"></i> Registro
                            </button>
                        </li>
                    </ul>
                    
                    <div class="tab-content">
                        <!-- Pestaña de Login -->
                        <div class="tab-pane fade show active" id="login" role="tabpanel">
                            <form method="POST">
                                <input type="hidden" name="accion" value="login">
                                
                                <div class="mb-3">
                                    <label for="email_login" class="form-label">Email</label>
                                    <input type="email" class="form-control" id="email_login" 
                                           name="email" required>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="contraseña_login" class="form-label">Contraseña</label>
                                    <input type="password" class="form-control" id="contraseña_login" 
                                           name="contraseña" required>
                                </div>
                                
                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="bi bi-box-arrow-in-right"></i> Iniciar Sesión
                                </button>
                                
                                <div class="mt-3 text-center">
                                    <small class="text-muted">
                                        Demo Admin: admin@gestion.com / admin123
                                    </small>
                                </div>
                            </form>
                        </div>
                        
                        <!-- Pestaña de Registro -->
                        <div class="tab-pane fade" id="registro" role="tabpanel">
                            <form method="POST">
                                <input type="hidden" name="accion" value="registro">
                                
                                <div class="mb-3">
                                    <label for="nombre" class="form-label">Nombre</label>
                                    <input type="text" class="form-control" id="nombre" 
                                           name="nombre" required>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="email_registro" class="form-label">Email</label>
                                    <input type="email" class="form-control" id="email_registro" 
                                           name="email" required>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="contraseña_registro" class="form-label">Contraseña</label>
                                    <input type="password" class="form-control" id="contraseña_registro" 
                                           name="contraseña" required>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="confirmar_contraseña" class="form-label">Confirmar Contraseña</label>
                                    <input type="password" class="form-control" id="confirmar_contraseña" 
                                           name="confirmar_contraseña" required>
                                </div>
                                
                                <button type="submit" class="btn btn-success w-100">
                                    <i class="bi bi-person-plus"></i> Registrarse
                                </button>
                                
                                <div class="mt-3 text-center">
                                    <small class="text-muted">
                                        Se registrará como "Miembro del equipo"
                                    </small>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
