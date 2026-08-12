-- =============================================================
-- Práctica Final - Entornos Gráficos (UTN)
-- Bases de datos usadas en los ejercicios de la cátedra.
-- =============================================================

-- ---------- Ejercicio N°7: CARRITO DE COMPRAS ----------
CREATE DATABASE IF NOT EXISTS Compras
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE Compras;

CREATE TABLE IF NOT EXISTS catalogo (
  id       INT AUTO_INCREMENT PRIMARY KEY,
  producto VARCHAR(100) NOT NULL,
  precio   DECIMAL(9,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO catalogo (producto, precio) VALUES
  ('Cafetera', 1250.00),
  ('Teclado inalámbrico', 780.50),
  ('Monitor LED 24"', 18500.00),
  ('Mouse óptico', 420.00),
  ('Parlantes 2.1', 2300.75);

-- ---------- Ejercicio N°6: SESIÓN CON BD (alumnos) ----------
CREATE DATABASE IF NOT EXISTS base2
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE base2;

CREATE TABLE IF NOT EXISTS alumnos (
  codigo      INT AUTO_INCREMENT PRIMARY KEY,
  nombre      VARCHAR(100) NOT NULL,
  codigocurso VARCHAR(50)  NOT NULL,
  mail        VARCHAR(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO alumnos (nombre, codigocurso, mail) VALUES
  ('Juan Pérez', 'EG-2026-01', 'juan@correo.com'),
  ('María López', 'EG-2026-01', 'maria@correo.com'),
  ('Carlos Díaz', 'EG-2026-02', 'carlos@correo.com');

-- ---------- Ejercicio N°8: BUSCADOR DE CANCIONES ----------
CREATE DATABASE IF NOT EXISTS prueba
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE prueba;

CREATE TABLE IF NOT EXISTS buscador (
  id        INT AUTO_INCREMENT PRIMARY KEY,
  canciones VARCHAR(150) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO buscador (canciones) VALUES
  ('Bohemian Rhapsody - Queen'),
  ('Imagine - John Lennon'),
  ('Smells Like Teen Spirit - Nirvana'),
  ('Billie Jean - Michael Jackson'),
  ('Hotel California - Eagles');
