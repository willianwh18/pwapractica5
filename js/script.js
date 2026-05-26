/* ============================================
   JavaScript principal de la aplicación
   ============================================ */

// Función para eliminar tarea
function eliminarTarea(tareaId) {
    if (confirm('¿Estás seguro de que deseas eliminar esta tarea?')) {
        fetch('../api/eliminar_tarea.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'tarea_id=' + tareaId
            })
            .then(response => response.json())
            .then(data => {
                if (data.resultado) {
                    alert('Tarea eliminada exitosamente');
                    location.reload();
                } else {
                    alert('Error: ' + data.mensaje);
                }
            })
            .catch(error => console.error('Error:', error));
    }
}

// Función para editar tarea
function editarTarea(tareaId) {
    alert('Función de edición en desarrollo');
}

// Función para eliminar usuario
function eliminarUsuario(usuarioId) {
    if (confirm('¿Estás seguro de que deseas eliminar este usuario?')) {
        fetch('../api/eliminar_usuario.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'usuario_id=' + usuarioId
            })
            .then(response => response.json())
            .then(data => {
                if (data.resultado) {
                    alert('Usuario eliminado exitosamente');
                    location.reload();
                } else {
                    alert('Error: ' + data.mensaje);
                }
            })
            .catch(error => console.error('Error:', error));
    }
}

// Función para editar usuario
function editarUsuario(usuarioId) {
    alert('Función de edición en desarrollo');
}

// Función para eliminar proyecto
function eliminarProyecto(proyectoId) {
    if (confirm('¿Estás seguro de que deseas eliminar este proyecto?')) {
        fetch('../api/eliminar_proyecto.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'proyecto_id=' + proyectoId
            })
            .then(response => response.json())
            .then(data => {
                if (data.resultado) {
                    alert('Proyecto eliminado exitosamente');
                    location.reload();
                } else {
                    alert('Error: ' + data.mensaje);
                }
            })
            .catch(error => console.error('Error:', error));
    }
}

// Función para editar proyecto
function editarProyecto(proyectoId) {
    alert('Función de edición en desarrollo');
}

// Validar formularios en Bootstrap
(function() {
    'use strict';
    window.addEventListener('load', function() {
        var forms = document.getElementsByClassName('needs-validation');
        var validation = Array.prototype.filter.call(forms, function(form) {
            form.addEventListener('submit', function(event) {
                if (form.checkValidity() === false) {
                    event.preventDefault();
                    event.stopPropagation();
                }
                form.classList.add('was-validated');
            }, false);
        });
    }, false);
})();

// Función para mostrar notificaciones
function mostrarNotificacion(mensaje, tipo = 'info') {
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${tipo} alert-dismissible fade show`;
    alertDiv.setAttribute('role', 'alert');
    alertDiv.innerHTML = `
        ${mensaje}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;

    const container = document.querySelector('.container-fluid');
    if (container) {
        container.insertBefore(alertDiv, container.firstChild);
    }

    // Auto-cerrar después de 5 segundos
    setTimeout(function() {
        alertDiv.remove();
    }, 5000);
}

// Función para actualizar estado de tarea (AJAX)
function actualizarEstadoTarea(tareaId, nuevoEstado) {
    fetch('../api/actualizar_tarea.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: 'tarea_id=' + tareaId + '&estado=' + nuevoEstado
        })
        .then(response => response.json())
        .then(data => {
            if (data.resultado) {
                mostrarNotificacion('Tarea actualizada exitosamente', 'success');
                setTimeout(() => location.reload(), 1500);
            } else {
                mostrarNotificacion('Error: ' + data.mensaje, 'danger');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            mostrarNotificacion('Error al actualizar la tarea', 'danger');
        });
}

// Validar email
function validarEmail(email) {
    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return re.test(email);
}

// Formatear fecha
function formatearFecha(fecha) {
    const opciones = { year: 'numeric', month: '2-digit', day: '2-digit' };
    return new Date(fecha).toLocaleDateString('es-ES', opciones);
}

// Esperar a que el DOM esté listo
document.addEventListener('DOMContentLoaded', function() {
    console.log('Aplicación de Gestión de Tareas cargada');

    // Inicializar tooltips de Bootstrap
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    // Inicializar popovers
    var popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'));
    var popoverList = popoverTriggerList.map(function(popoverTriggerEl) {
        return new bootstrap.Popover(popoverTriggerEl);
    });
});