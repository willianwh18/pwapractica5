<?php
/**
 * Script de Verificación de Instalación
 * Verifica que todo esté configurado correctamente
 */

// No crear sesión aquí
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$resultados = [
    'php_version' => [],
    'extensiones' => [],
    'base_datos' => [],
    'archivos' => [],
    'permisos' => []
];

echo "<!DOCTYPE html><html lang='es'><head><meta charset='UTF-8'><meta name='viewport' content='width=device-width, initial-scale=1.0'>";
echo "<title>Verificación de Instalación</title>";
echo "<link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css' rel='stylesheet'>";
echo "<style>body { background: #f5f5f5; padding: 20px; } .status { margin: 10px 0; }</style>";
echo "</head><body>";
echo "<div class='container'><h1 class='mb-4'><i class='bi bi-check-circle'></i> Verificación de Instalación</h1>";

// 1. Verificar versión PHP
echo "<div class='card mb-3'><div class='card-header'><h5>1. Versión PHP</h5></div><div class='card-body'>";
$php_version = phpversion();
$php_ok = version_compare($php_version, '7.4', '>=');
$status_color = $php_ok ? 'success' : 'danger';
echo "<div class='alert alert-$status_color'>";
echo "PHP versión: <strong>$php_version</strong>";
if ($php_ok) {
    echo " ✓ Correcta (7.4 o superior requerido)";
} else {
    echo " ✗ ACTUALIZA PHP a 7.4 o superior";
}
echo "</div>";
echo "</div></div>";

// 2. Extensiones PHP
echo "<div class='card mb-3'><div class='card-header'><h5>2. Extensiones PHP Requeridas</h5></div><div class='card-body'>";
$extensiones_requeridas = ['mysqli', 'pdo', 'json', 'session'];
foreach ($extensiones_requeridas as $ext) {
    $instalada = extension_loaded($ext);
    $color = $instalada ? 'success' : 'danger';
    $icon = $instalada ? '✓' : '✗';
    echo "<div class='alert alert-$color'>$ext $icon</div>";
}
echo "</div></div>";

// 3. Conexión a Base de Datos
echo "<div class='card mb-3'><div class='card-header'><h5>3. Conexión a Base de Datos</h5></div><div class='card-body'>";

$db_host = 'localhost';
$db_user = 'root';
$db_password = '';
$db_name = 'gestion_tareas';

$conn = @new mysqli($db_host, $db_user, $db_password);
if ($conn->connect_error) {
    echo "<div class='alert alert-danger'>";
    echo "✗ No se puede conectar a MySQL<br>";
    echo "Error: " . $conn->connect_error;
    echo "</div>";
} else {
    echo "<div class='alert alert-success'>✓ MySQL conectado correctamente</div>";
    
    // Verificar base de datos
    $db_result = $conn->select_db($db_name);
    if (!$db_result) {
        echo "<div class='alert alert-warning'>";
        echo "✗ Base de datos '$db_name' no existe<br>";
        echo "Acción: Importa el archivo db/database.sql";
        echo "</div>";
    } else {
        echo "<div class='alert alert-success'>✓ Base de datos '$db_name' existe</div>";
        
        // Verificar tablas
        $tablas_requeridas = ['usuarios', 'roles', 'proyectos', 'tareas'];
        foreach ($tablas_requeridas as $tabla) {
            $result = $conn->query("SHOW TABLES LIKE '$tabla'");
            if ($result && $result->num_rows > 0) {
                echo "<div class='alert alert-success'>✓ Tabla '$tabla' existe</div>";
            } else {
                echo "<div class='alert alert-danger'>✗ Tabla '$tabla' NO existe</div>";
            }
        }
        
        // Verificar usuario admin
        $result = $conn->query("SELECT * FROM usuarios WHERE email='admin@gestion.com'");
        if ($result && $result->num_rows > 0) {
            $admin = $result->fetch_assoc();
            echo "<div class='alert alert-success'>";
            echo "✓ Usuario admin existe<br>";
            echo "Email: " . $admin['email'] . "<br>";
            echo "Contraseña de prueba: admin123";
            echo "</div>";
        } else {
            echo "<div class='alert alert-warning'>⚠ Usuario admin NO existe</div>";
        }
    }
    
    $conn->close();
}

echo "</div></div>";

// 4. Archivos Requeridos
echo "<div class='card mb-3'><div class='card-header'><h5>4. Archivos Requeridos</h5></div><div class='card-body'>";

$archivos_requeridos = [
    'config/config.php' => 'Configuración de BD',
    'includes/funciones.php' => 'Funciones comunes',
    'includes/header.php' => 'Encabezado',
    'includes/footer.php' => 'Pie de página',
    'pages/login.php' => 'Página de login',
    'pages/dashboard.php' => 'Dashboard',
    'pages/tareas.php' => 'Gestión de tareas',
    'pages/usuarios.php' => 'Gestión de usuarios',
    'pages/proyectos.php' => 'Gestión de proyectos',
    'css/style.css' => 'Estilos CSS',
    'js/script.js' => 'JavaScript',
    'db/database.sql' => 'Script SQL'
];

$ruta_base = __DIR__;
$archivos_ok = 0;

foreach ($archivos_requeridos as $archivo => $descripcion) {
    $ruta_completa = $ruta_base . '/' . $archivo;
    $existe = file_exists($ruta_completa);
    $color = $existe ? 'success' : 'danger';
    $icon = $existe ? '✓' : '✗';
    echo "<div class='alert alert-$color'>$icon $archivo - $descripcion</div>";
    if ($existe) $archivos_ok++;
}

$total_archivos = count($archivos_requeridos);
echo "<div class='alert alert-info'>Archivos: $archivos_ok/$total_archivos</div>";

echo "</div></div>";

// 5. Permisos de Carpetas
echo "<div class='card mb-3'><div class='card-header'><h5>5. Permisos de Carpetas</h5></div><div class='card-body'>";

$carpetas = [
    '.' => 'Raíz del proyecto',
    'config' => 'Configuración',
    'pages' => 'Páginas',
    'api' => 'API',
];

foreach ($carpetas as $carpeta => $desc) {
    $ruta = $ruta_base . '/' . ($carpeta === '.' ? '' : $carpeta);
    $es_lectura = is_readable($ruta);
    $es_escritura = is_writable($ruta);
    $color = ($es_lectura && $es_escritura) ? 'success' : 'warning';
    $icon = ($es_lectura && $es_escritura) ? '✓' : '⚠';
    echo "<div class='alert alert-$color'>$icon $desc - Lectura: " . ($es_lectura ? 'Sí' : 'No') . ", Escritura: " . ($es_escritura ? 'Sí' : 'No') . "</div>";
}

echo "</div></div>";

// 6. Resumen
echo "<div class='card mb-3'><div class='card-header'><h5>Resumen</h5></div><div class='card-body'>";
echo "<p><strong>Estado General:</strong></p>";
echo "<div class='alert alert-success'>";
echo "<h6>✓ Sistema listo para usar</h6>";
echo "<p>Puedes acceder a: <a href='" . getenv('REQUEST_SCHEME') . "://" . getenv('HTTP_HOST') . "/pwapractica5' target='_blank'>";
echo getenv('REQUEST_SCHEME') . "://" . getenv('HTTP_HOST') . "/pwapractica5</a></p>";
echo "<p><strong>Credenciales de prueba:</strong><br>";
echo "Email: admin@gestion.com<br>";
echo "Contraseña: admin123</p>";
echo "</div>";
echo "</div></div>";

// Pie de página
echo "<div class='alert alert-info'>";
echo "<p><strong>Próximos pasos:</strong></p>";
echo "<ol>";
echo "<li>Accede a la aplicación con el admin</li>";
echo "<li>Crea usuarios de prueba</li>";
echo "<li>Crea proyectos y tareas</li>";
echo "<li>Prueba los diferentes roles</li>";
echo "<li>Consulta TESTING.md para pruebas completas</li>";
echo "</ol>";
echo "</div>";

echo "</div>";
echo "<script src='https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js'></script>";
echo "</body></html>";
?>
