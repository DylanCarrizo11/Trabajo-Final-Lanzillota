CREATE DATABASE IF NOT EXISTS proyecto_materias;
USE proyecto_materias;

-- ===============================
-- TABLA USUARIOS
-- ===============================
CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tipoDoc VARCHAR(5) NOT NULL,
    usuario VARCHAR(20) NOT NULL UNIQUE,
    nombre VARCHAR(50) NOT NULL,
    apellido VARCHAR(50) NOT NULL,
    division VARCHAR(20) NOT NULL,
    clave VARCHAR(20) NOT NULL
);

-- ===============================
-- TABLA MATERIAS
-- ===============================
CREATE TABLE materias (
    id INT PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL,
    docente VARCHAR(50) NOT NULL,
    curso VARCHAR(30) NOT NULL
);

-- ===============================
-- TABLA ACCIONES (HISTORIAL)
-- ===============================
CREATE TABLE acciones (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tipo VARCHAR(40) NOT NULL,
    materia_id INT,
    usuario_doc VARCHAR(20),
    fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (materia_id) REFERENCES materias(id)
        ON UPDATE CASCADE
        ON DELETE SET NULL,

    FOREIGN KEY (usuario_doc) REFERENCES usuarios(usuario)
        ON UPDATE CASCADE
        ON DELETE SET NULL
);
