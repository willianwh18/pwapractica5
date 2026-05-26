# Sistema de Gestión de Tareas por Equipos

## Descripción
Aplicación web para gestionar tareas en una organización con control de usuarios, roles y permisos. Permite a los usuarios trabajar con diferentes niveles de acceso según su rol.

## Características
- ✅ **Gestión de Usuarios**: Crear, editar y eliminar usuarios con diferentes roles
- ✅ **Gestión de Proyectos**: Crear proyectos y asignarles gerentes
- ✅ **Gestión de Tareas**: Crear, editar, eliminar y actualizar tareas
- ✅ **Sistema de Roles**: 3 roles con permisos diferenciados
- ✅ **Dashboard Personalizado**: Visualización según el rol del usuario
- ✅ **Autenticación Segura**: Contraseñas hasheadas con bcrypt
- ✅ **Interfaz Responsiva**: Diseño con Bootstrap 5

## Roles y Permisos

### 1. Administrador
- Crear, editar y eliminar usuarios
- Asignar roles a usuarios
- Ver todos los proyectos y tareas
- Crear proyectos
- Crear y asignar tareas

### 2. Gerente de Proyecto
- Crear, editar y eliminar tareas en su proyecto
- Asignar tareas a miembros del equipo
- Ver el estado de las tareas
- Crear proyectos
- Ver dashboard general

### 3. Miembro del Equipo
- Ver tareas asignadas
- Actualizar el estado de sus tareas
- Ver su perfil
- Ver dashboard personal

## Tecnologías Utilizadas
- **Frontend**: HTML5, CSS3, Bootstrap 5, JavaScript
- **Backend**: PHP 8+
- **Base de Datos**: MySQL
- **Servidor**: Apache (XAMPP)

## Requisitos
- PHP 7.4+
- MySQL 5.7+
- Apache
- XAMPP instalado

## Instalación

### Paso 1: Descargar el Proyecto
Coloca el proyecto en la carpeta `htdocs` de XAMPP:
```
C:\xampp\htdocs\pwapractica5
```

### Paso 2: Crear la Base de Datos
1. Abre phpMyAdmin: `http://localhost/phpmyadmin`
2. Crea una nueva base de datos llamada `gestion_tareas`
3. Importa el archivo `db/database.sql`:
   - Ve a la base de datos `gestion_tareas`
   - Haz clic en la pestaña "Importar"
   - Selecciona el archivo `db/database.sql`
   - Haz clic en "Ejecutar"

**O** ejecuta el SQL directamente en phpMyAdmin copiando el contenido de `db/database.sql`

### Paso 3: Verificar la Configuración
Edita el archivo `config/config.php` si necesitas cambiar los parámetros de conexión:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASSWORD', '');
define('DB_NAME', 'gestion_tareas');
```

### Paso 4: Acceder a la Aplicación
1. Inicia Apache y MySQL en XAMPP
2. Abre tu navegador y ve a: `http://localhost/pwapractica5`
3. Serás redirigido al login

## Credenciales de Prueba

### Admin (Creado por defecto)
- **Email**: admin@gestion.com
- **Contraseña**: admin123

### Cómo Crear Nuevas Cuentas
1. En la página de Login, ve a la pestaña "Registro"
2. Completa los datos del nuevo usuario
3. Se registrará como "Miembro del Equipo" por defecto
4. El Administrador puede cambiar su rol desde la página de "Gestión de Usuarios"

## Estructura del Proyecto

```
pwapractica5/
├── config/
│   └── config.php           # Configuración de base de datos
├── includes/
│   ├── funciones.php        # Funciones compartidas
│   ├── header.php           # Encabezado (navbar)
│   └── footer.php           # Pie de página
├── pages/
│   ├── login.php            # Página de login/registro
│   ├── dashboard.php        # Panel principal
│   ├── tareas.php           # Gestión de tareas
│   ├── usuarios.php         # Gestión de usuarios (Admin)
│   ├── proyectos.php        # Gestión de proyectos
│   ├── perfil.php           # Perfil del usuario
│   ├── logout.php           # Cerrar sesión
│   └── acceso_denegado.php  # Página de acceso denegado
├── api/
│   ├── actualizar_tarea.php # API para actualizar tarea
│   ├── eliminar_tarea.php   # API para eliminar tarea
│   ├── eliminar_usuario.php # API para eliminar usuario
│   └── eliminar_proyecto.php # API para eliminar proyecto
├── css/
│   └── style.css            # Estilos personalizados
├── js/
│   └── script.js            # JavaScript principal
├── db/
│   └── database.sql         # Script de base de datos
└── index.php                # Archivo de inicio
```

## Flujo de Trabajo

### 1. Crear Proyecto
1. Ir a "Proyectos" (solo para Admin y Gerentes)
2. Hacer clic en "Nuevo Proyecto"
3. Completar los datos del proyecto
4. Enviar

### 2. Crear Tarea
1. Ir a "Tareas"
2. Hacer clic en "Nueva Tarea"
3. Completar los datos de la tarea
4. Seleccionar usuario asignado y proyecto
5. Enviar

### 3. Actualizar Tarea
Como miembro del equipo:
1. Ir a "Tareas"
2. Ver la tabla de tareas
3. Hacer clic en "Editar" para actualizar estado

### 4. Crear Usuario (Admin)
1. Ir a "Usuarios"
2. Hacer clic en "Nuevo Usuario"
3. Completar datos y asignar rol
4. Enviar

## Funcionalidades Adicionales

### Dashboard
- Muestra estadísticas de tareas (Pendientes, En proceso, Completadas)
- Tablero personalizado según el rol
- Acceso rápido a las tareas más recientes

### Filtros
- Filtrar tareas por estado
- Filtrar tareas por proyecto
- Búsqueda de usuarios

### Seguridad
- Contraseñas hasheadas con bcrypt
- Validación de sesión en cada página
- Control de permisos según rol
- Inyección SQL prevenida con prepared statements

## Notas Importantes

1. **Base de Datos**: Se crea un usuario Admin por defecto con contraseña: `admin123`
2. **Seguridad**: Para producción, cambiar la contraseña del admin y usar HTTPS
3. **Sesiones**: Las sesiones se destruyen al cerrar sesión
4. **Roles**: Los roles se pueden modificar editando la base de datos
5. **Contraseñas**: Las nuevas contraseñas se hashean al registrarse

## Pasos para Desplegar en Internet

### Opción 1: Hosting Compartido
1. Comprar plan de hosting con soporte PHP y MySQL
2. Usar FTP para subir los archivos
3. Crear la base de datos en el panel de control
4. Importar el SQL
5. Actualizar `config/config.php` con credenciales del servidor

### Opción 2: Servidores en la Nube
- **AWS**: EC2 + RDS
- **Google Cloud**: Compute Engine + Cloud SQL
- **Azure**: App Service + Azure Database for MySQL
- **DigitalOcean**: Droplets + Managed Databases

## Desarrollo Futuro

- [ ] Edición de tareas existentes
- [ ] Edición de proyectos
- [ ] Edición de usuarios
- [ ] Notificaciones por email
- [ ] Historial de cambios
- [ ] Comentarios en tareas
- [ ] Archivos adjuntos
- [ ] Reportes y estadísticas
- [ ] API RESTful completa
- [ ] Autenticación con Google/GitHub
- [ ] Exportar a PDF/Excel
- [ ] Gráficos de progreso

## Solución de Problemas

### Error de conexión a la base de datos
- Verifica que MySQL esté corriendo
- Verifica los datos en `config/config.php`
- Asegúrate de que la base de datos existe

### Error 404 al acceder
- Verifica que el archivo existe
- Comprueba la ruta en la URL
- Verifica que Apache esté corriendo

### No puedo iniciar sesión
- Verifica que has creado la cuenta
- Revisa las credenciales ingresadas
- Comprueba que la base de datos está actualizada

### Las sesiones no persisten
- Verifica que las cookies están habilitadas
- Comprueba que la configuración de sesión es correcta en PHP

## Contacto y Soporte
Para reportar problemas o sugerencias, contacta al administrador.

## Licencia
Proyecto educativo

---

**Última actualización**: 25 de mayo de 2026
