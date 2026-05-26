# Guía de Pruebas

## Preparación del Entorno

### 1. Base de Datos
- [ ] Base de datos `gestion_tareas` creada
- [ ] Tabla `usuarios` con admin@gestion.com
- [ ] Tabla `roles` con 3 roles
- [ ] Tabla `proyectos` existente
- [ ] Tabla `tareas` existente

### 2. Servicios
- [ ] Apache iniciado (XAMPP)
- [ ] MySQL iniciado (XAMPP)
- [ ] Archivo hosts: `localhost/pwapractica5`

---

## Pruebas de Autenticación

### Test 1: Login Admin
```
1. Acceder a http://localhost/pwapractica5
2. Email: admin@gestion.com
3. Contraseña: admin123
✓ Debe redirigir al dashboard
```

### Test 2: Registro de Nuevo Usuario
```
1. En login, pestaña "Registro"
2. Rellenar:
   - Nombre: Juan Pérez
   - Email: juan@test.com
   - Contraseña: test123
   - Confirmar: test123
3. Enviar
✓ Debe mostrar "Registro exitoso"
✓ Debe crearse con rol "Miembro del equipo"
```

### Test 3: Login Nuevo Usuario
```
1. Iniciar sesión con juan@test.com / test123
✓ Debe entrar al dashboard
✓ Debe mostrar panel de miembro
```

### Test 4: Logout
```
1. Hacer clic en nombre del usuario
2. Clic en "Cerrar Sesión"
✓ Debe redirigir a login
✓ Sesión debe destruirse
```

---

## Pruebas de Roles - ADMINISTRADOR

### Test 5: Acceso a Usuarios (Admin)
```
1. Ir a "Usuarios"
✓ Debe mostrar tabla con todos los usuarios
✓ Debe ver botón "Nuevo Usuario"
```

### Test 6: Crear Usuario
```
1. Clic en "Nuevo Usuario"
2. Rellenar:
   - Nombre: Gerente Test
   - Email: gerente@test.com
   - Contraseña: gerente123
   - Rol: Gerente de proyecto
3. Enviar
✓ Usuario debe aparecer en tabla
✓ Debe poder loguear con nuevas credenciales
```

### Test 7: Crear Proyecto (Admin)
```
1. Ir a "Proyectos"
2. Clic en "Nuevo Proyecto"
3. Rellenar:
   - Nombre: Proyecto Test
   - Descripción: Descripción de prueba
   - Gerente: Gerente Test
4. Enviar
✓ Proyecto debe aparecer
✓ Debe mostrar el gerente asignado
```

### Test 8: Crear Tarea (Admin)
```
1. Ir a "Tareas"
2. Clic en "Nueva Tarea"
3. Rellenar:
   - Título: Tarea de prueba
   - Descripción: Descripción
   - Asignar a: Juan Pérez
   - Proyecto: Proyecto Test
   - Prioridad: Alta
   - Vencimiento: 2026-05-30
4. Enviar
✓ Tarea debe aparecer en tabla
✓ Debe mostrar estado "Pendiente"
```

### Test 9: Filtrar Tareas
```
1. Ir a "Tareas"
2. Filtrar por estado: "Pendiente"
✓ Debe mostrar solo tareas pendientes
3. Filtrar por proyecto
✓ Debe filtrar correctamente
```

### Test 10: Dashboard Admin
```
1. Ir a "Dashboard"
✓ Debe mostrar total de tareas
✓ Debe mostrar pendientes, en proceso, completadas
✓ Debe mostrar total de usuarios
✓ Debe mostrar total de proyectos
```

---

## Pruebas de Roles - GERENTE DE PROYECTO

### Test 11: Acceso Gerente
```
1. Loguear como gerente@test.com / gerente123
✓ Debe ver "Proyectos" en navbar
✓ Debe ver "Tareas" en navbar
✓ No debe ver "Usuarios"
```

### Test 12: Gerente - Crear Proyecto
```
1. Ir a "Proyectos"
2. Crear proyecto
3. Se asigna automáticamente al gerente
✓ Debe guardar correctamente
```

### Test 13: Gerente - Crear Tarea
```
1. Ir a "Tareas"
2. Crear tarea
✓ Puede asignar a cualquier miembro
✓ Puede seleccionar su proyecto
```

### Test 14: Gerente - Eliminar Tarea
```
1. Ir a "Tareas"
2. Clic en botón "Eliminar"
✓ Debe mostrar confirmación
✓ Debe eliminar exitosamente
```

---

## Pruebas de Roles - MIEMBRO DEL EQUIPO

### Test 15: Acceso Miembro
```
1. Loguear como juan@test.com / test123
✓ No debe ver "Usuarios"
✓ No debe ver "Proyectos"
✓ Debe ver "Tareas"
```

### Test 16: Miembro - Ver Tareas
```
1. Ir a "Tareas"
✓ Debe ver solo sus tareas asignadas
✓ Debe ver tabla con información
```

### Test 17: Miembro - No puede crear tarea
```
1. Ir a "Tareas"
✓ No debe ver botón "Nueva Tarea"
```

### Test 18: Miembro - Dashboard
```
1. Ir a "Dashboard"
✓ Debe mostrar solo sus tareas
✓ No debe mostrar stats de usuarios/proyectos
```

### Test 19: Miembro - Perfil
```
1. Clic en nombre de usuario
2. Clic en "Mi Perfil"
✓ Debe mostrar datos personales
✓ Debe permitir editar nombre y email
```

---

## Pruebas de Seguridad

### Test 20: Acceso Directo Sin Autenticación
```
1. Cerrar sesión
2. Ir directamente a http://localhost/pwapractica5/pages/dashboard.php
✓ Debe redirigir a login
```

### Test 21: Acceso a Página de Admin sin Permisos
```
1. Loguear como miembro
2. Ir a http://localhost/pwapractica5/pages/usuarios.php
✓ Debe redirigir a "acceso_denegado.php"
```

### Test 22: SQL Injection
```
1. En login, email: admin@gestion.com' OR '1'='1
2. Contraseña: anything
✓ Debe fallar - no se debe inyectar SQL
```

### Test 23: Contraseña Segura
```
1. Verificar en BD que contraseña no es texto plano
2. Usar query: SELECT * FROM usuarios;
✓ Contraseña debe estar hasheada (empieza con $2y$)
```

---

## Pruebas de Interfaz

### Test 24: Responsividad
```
1. Abrir en navegador de escritorio
✓ Debe verse bien en pantalla grande
2. Redimensionar a móvil (375px)
✓ Debe verse bien en móvil
3. Probar en tablet (768px)
✓ Debe verse bien
```

### Test 25: Navegación
```
1. Clic en logo
✓ Debe ir al dashboard
2. Clic en cada item del navbar
✓ Todos deben funcionar
```

### Test 26: Modal y Formularios
```
1. Abrir modal de crear tarea
✓ Campos deben ser validados
2. No llenar campo requerido e intentar enviar
✓ Debe mostrar error
```

### Test 27: Alertas
```
1. Crear usuario exitosamente
✓ Debe mostrar alerta verde
2. Intentar crear con email existente
✓ Debe mostrar alerta roja
```

---

## Pruebas Funcionales Completas

### Escenario 1: Ciclo Completo de Tarea
```
1. Admin crea proyecto "WebApp"
2. Admin crea 3 tareas en el proyecto
3. Admin asigna tareas a diferentes miembros
4. Gerente ve sus tareas
5. Miembro actualiza estado a "En proceso"
6. Gerente ve cambio en estado
7. Miembro marca como "Completado"
8. Admin verifica tarea completada
✓ Todo debe fluir correctamente
```

### Escenario 2: Gestión de Equipo
```
1. Admin crea 3 usuarios: 1 Gerente, 2 Miembros
2. Admin crea proyecto asignado a gerente
3. Gerente asigna tareas a sus miembros
4. Miembros actualizan tareas
5. Admin ve todo el progreso
✓ El flujo debe ser coherente
```

---

## Checklist Final

### Antes de Entregar
- [ ] Todas las pruebas pasadas
- [ ] Base de datos funcionando
- [ ] Autenticación segura
- [ ] Roles implementados correctamente
- [ ] Interfaz responsiva
- [ ] Sin errores en consola
- [ ] Sin errores PHP en logs
- [ ] Documentación completa

### Archivos Verificados
- [ ] config/config.php
- [ ] includes/funciones.php
- [ ] pages/ (todas las páginas)
- [ ] api/ (todos los endpoints)
- [ ] css/style.css
- [ ] js/script.js
- [ ] db/database.sql

### Documentación
- [ ] README.md completo
- [ ] INSTALL.md clara
- [ ] TESTING.md (este archivo)

---

## Notas de Desarrollo

- Prepared statements usados contra SQL injection
- Contraseñas hasheadas con bcrypt
- Session management implementado
- Validación de lado servidor y cliente
- Código modular y reutilizable
- Interfaz intuitiva con Bootstrap 5

---

**Última actualización**: 25 de mayo de 2026
