# Guía Rápida de Instalación

## ⚡ Instalación en 5 Minutos

### 1️⃣ Descargar y Colocar Archivos
```bash
# Los archivos ya están en:
C:\xampp\htdocs\pwapractica5
```

### 2️⃣ Iniciar Servicios
- Abre **XAMPP Control Panel**
- Haz clic en "Start" para **Apache** y **MySQL**

### 3️⃣ Crear Base de Datos

#### Método A: phpMyAdmin
1. Abre `http://localhost/phpmyadmin`
2. Crea nueva BD: `gestion_tareas`
3. Importa archivo `db/database.sql`

#### Método B: Línea de Comandos
```bash
mysql -u root -p < C:\xampp\htdocs\pwapractica5\db\database.sql
```

### 4️⃣ Acceder a la Aplicación
```
http://localhost/pwapractica5
```

### 5️⃣ Login
- **Email**: admin@gestion.com
- **Contraseña**: admin123

## 🎯 Funcionalidades Inmediatas

### Administrador
```
✓ Crear/Eliminar usuarios
✓ Asignar roles
✓ Ver todos los proyectos
✓ Ver todas las tareas
```

### Gerente de Proyecto
```
✓ Crear proyectos
✓ Crear/Editar tareas en el proyecto
✓ Asignar tareas a equipos
✓ Ver estado de tareas
```

### Miembro del Equipo
```
✓ Ver tareas asignadas
✓ Actualizar estado de tareas
✓ Ver su perfil
✓ Ver dashboard personal
```

## 🐛 Problemas Comunes

### Base de datos no existe
```sql
CREATE DATABASE gestion_tareas;
USE gestion_tareas;
-- Luego importar database.sql
```

### No puedo conectar
1. Verifica que MySQL está corriendo
2. Verifica usuario/contraseña en `config/config.php`
3. Comprueba que está en localhost

### Permisos de archivo
```bash
# En Windows (si es necesario)
# Asegura que XAMPP puede escribir en la carpeta
icacls "C:\xampp\htdocs\pwapractica5" /grant:r "%USERNAME%":F /t
```

## 📁 Archivos Importantes

- `config/config.php` - Configuración de BD
- `db/database.sql` - Script SQL
- `pages/login.php` - Sistema de autenticación
- `includes/funciones.php` - Funciones comunes

## 🚀 Próximos Pasos

1. Crear más usuarios de prueba
2. Crear proyectos
3. Crear tareas
4. Probar diferentes roles
5. Explorar el dashboard

## 📱 Versión Mobile
La aplicación es totalmente responsiva y funciona en:
- ✓ Computadoras
- ✓ Tablets
- ✓ Teléfonos móviles

## ⚙️ Configuración Avanzada

### Cambiar Contraseña del Admin
```sql
UPDATE usuarios SET contraseña = PASSWORD('nueva_contraseña') WHERE id = 1;
```

### Cambiar Zona Horaria (PHP)
En `config/config.php` agrega:
```php
date_default_timezone_set('America/Mexico_City');
```

### Cambiar Puerto
En `config/config.php`:
```php
define('SITE_URL', 'http://localhost:8080/pwapractica5/');
```

## 📞 Soporte
Consulta README.md para información completa
