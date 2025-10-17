CREATE DATABASE IF NOT EXISTS clientesdb;
USE clientesdb;

CREATE TABLE IF NOT EXISTS clientes (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre   VARCHAR(100) NOT NULL,
  correo   VARCHAR(100) NOT NULL,
  telefono VARCHAR(20)  NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO clientes (nombre, correo, telefono) VALUES
('Ana Gómez', 'ana@gmail.com', '3001234567'),
('Luis Pérez', 'luis@gmail.com', '3019876543'),
('María Ruiz', 'maria@gmail.com', '3025557777');
