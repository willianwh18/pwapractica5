-- Crear base de datos
CREATE DATABASE IF NOT EXISTS gestion_tareas;
USE gestion_tareas;

-- Tabla de roles
CREATE TABLE roles (
  rol_id INT AUTO_INCREMENT PRIMARY KEY,
  rol_nombre VARCHAR(30) NOT NULL UNIQUE
);

-- Tabla de usuarios
CREATE TABLE usuarios (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(50) NOT NULL,
  email VARCHAR(100) UNIQUE NOT NULL,
  contraseña VARCHAR(255) NOT NULL,
  rol_id INT NOT NULL,
  fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (rol_id) REFERENCES roles(rol_id)
);

-- Tabla de proyectos
CREATE TABLE proyectos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(100) NOT NULL,
  descripcion VARCHAR(300),
  gerente_id INT NOT NULL,
  estado VARCHAR(20) DEFAULT 'Activo',
  fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (gerente_id) REFERENCES usuarios(id)
);

-- Tabla de tareas
CREATE TABLE tareas (
  id INT AUTO_INCREMENT PRIMARY KEY,
  titulo VARCHAR(100) NOT NULL,
  descripcion VARCHAR(500),
  estado VARCHAR(20) CHECK(estado IN('Pendiente', 'En proceso', 'Completado')) NOT NULL DEFAULT 'Pendiente',
  usuario_id INT NOT NULL,
  proyecto_id INT NOT NULL,
  prioridad VARCHAR(20) DEFAULT 'Normal',
  fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  fecha_vencimiento DATE,
  FOREIGN KEY (usuario_id) REFERENCES usuarios(id),
  FOREIGN KEY (proyecto_id) REFERENCES proyectos(id)
);

-- Insertar roles
INSERT INTO roles (rol_nombre) VALUES ('Administrador');
INSERT INTO roles (rol_nombre) VALUES ('Gerente de proyecto');
INSERT INTO roles (rol_nombre) VALUES ('Miembro del equipo');

-- Insertar usuario administrador de ejemplo (contraseña: admin123)
-- Hash generado con: password_hash('admin123', PASSWORD_BCRYPT)
INSERT INTO usuarios (nombre, email, contraseña, rol_id) 
VALUES ('Administrador', 'admin@gestion.com', '$2y$10$rXAhdzInxKe6llODmqoeFO7SdzDDVUMHvFQ.gSwNaUBKvWxvjGkZG', 1);
