<?php
/**
 * Validador de Errores
 * Verifica que no haya errores en la aplicación
 */

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/funciones.php';

$errores = [];
$advertencias = [];
$exitos = [];

// 1. Verificar si el archivo JS está correcto
$js_content = file_get_contents(__DIR__ . '/js/script.js');
if (strpos($js_content, '<?php') !== false) {
    $errores[] = "⚠️ JavaScript contiene código PHP (deberá ser procesado como PHP o usar variables globales)";
} else {
    $exitos[] = "✓ JavaScript no contiene código PHP";
}

// 2. Verificar conexión a BD
try {
    $test_query = $conn->query("SELECT 1");
    if ($test_query) {
        $exitos[] = "✓ Conexión a base de datos correcta";
    } else {
        $errores[] = "✗ Error al consultar la base de datos";
    }
} catch (Exception $e) {
    $errores[] = "✗ Error de conexión: " . $e->getMessage();
}

// 3. Verificar tablas de BD
$tablas_requeridas = ['usuarios', 'roles', 'proyectos', 'tareas'];
foreach ($tablas_requeridas as $tabla) {
    $result = $conn->query("SHOW TABLES LIKE '$tabla'");
    if ($result && $result->num_rows > 0) {
        $exitos[] = "✓ Tabla '$tabla' existe";
    } else {
        $errores[] = "✗ Tabla '$tabla' no existe";
    }
}

// 4. Verificar usuario admin
$admin_check = $conn->query("SELECT * FROM usuarios WHERE email='admin@gestion.com'");
if ($admin_check && $admin_check->num_rows > 0) {
    $exitos[] = "✓ Usuario admin existe";
} else {
    $advertencias[] = "⚠️ Usuario admin no existe - deberá ser creado manualmente";
}

// 5. Verificar constantes definidas
$constantes_requeridas = ['DB_HOST', 'DB_USER', 'DB_NAME', 'SITE_URL', 'SITE_NAME', 'ROL_ADMIN', 'ROL_GERENTE', 'ROL_MIEMBRO'];
foreach ($constantes_requeridas as $const) {
    if (defined($const)) {
        $exitos[] = "✓ Constante '$const' definida";
    } else {
        $errores[] = "✗ Constante '$const' no definida";
    }
}

// 6. Verificar archivos críticos
$archivos_criticos = [
    'config/config.php',
    'includes/funciones.php',
    'includes/header.php',
    'includes/footer.php',
    'pages/login.php',
    'pages/dashboard.php',
    'pages/tareas.php',
    'pages/usuarios.php',
    'pages/proyectos.php',
    'api/actualizar_tarea.php',
    'css/style.css',
    'js/script.js'
];

foreach ($archivos_criticos as $archivo) {
    $ruta = __DIR__ . '/' . $archivo;
    if (file_exists($ruta)) {
        $exitos[] = "✓ Archivo '$archivo' existe";
    } else {
        $errores[] = "✗ Archivo '$archivo' NO existe";
    }
}

// Salida HTML
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Validador de Errores - Gestión de Tareas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { padding: 20px; background: #f5f5f5; }
        .success { color: #28a745; }
        .error { color: #dc3545; }
        .warning { color: #ffc107; }
    </style>
</head>
<body>
<div class="container">
    <h1 class="mb-4"><i class="bi bi-check-circle"></i> Validador de Errores</h1>
    
    <?php if (count($errores) > 0): ?>
    <div class="card mb-3 border-danger">
        <div class="card-header bg-danger text-white">
            <h5 class="mb-0">❌ Errores Encontrados (<?php echo count($errores); ?>)</h5>
        </div>
        <div class="card-body">
            <?php foreach ($errores as $error): ?>
            <div class="error mb-2">• <?php echo $error; ?></div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>
    
    <?php if (count($advertencias) > 0): ?>
    <div class="card mb-3 border-warning">
        <div class="card-header bg-warning text-dark">
            <h5 class="mb-0">⚠️ Advertencias (<?php echo count($advertencias); ?>)</h5>
        </div>
        <div class="card-body">
            <?php foreach ($advertencias as $adv): ?>
            <div class="warning mb-2">• <?php echo $adv; ?></div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>
    
    <?php if (count($exitos) > 0): ?>
    <div class="card mb-3 border-success">
        <div class="card-header bg-success text-white">
            <h5 class="mb-0">✓ Validaciones Exitosas (<?php echo count($exitos); ?>)</h5>
        </div>
        <div class="card-body">
            <?php foreach ($exitos as $exito): ?>
            <div class="success mb-2">• <?php echo $exito; ?></div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>
    
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">📊 Resumen</h5>
        </div>
        <div class="card-body">
            <p><strong>Total Validaciones:</strong> <?php echo count($exitos); ?></p>
            <p><strong>Advertencias:</strong> <?php echo count($advertencias); ?></p>
            <p><strong>Errores:</strong> <?php echo count($errores); ?></p>
            
            <?php if (count($errores) == 0 && count($advertencias) == 0): ?>
            <div class="alert alert-success mt-3">
                ✅ ¡Todo está correcto! La aplicación está lista para usar.
            </div>
            <?php elseif (count($errores) == 0): ?>
            <div class="alert alert-warning mt-3">
                ⚠️ Hay algunas advertencias. Verifica que todo funcione correctamente.
            </div>
            <?php else: ?>
            <div class="alert alert-danger mt-3">
                ❌ Hay errores que deben ser corregidos antes de usar la aplicación.
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
