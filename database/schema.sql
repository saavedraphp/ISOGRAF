-- Crear la base de datos
CREATE DATABASE demo_clientes;
GO

USE demo_clientes;
GO

-- Crear la tabla clientes
CREATE TABLE clientes (
    id INT IDENTITY(1,1) PRIMARY KEY,
    nombre NVARCHAR(100) NOT NULL,
    apellido NVARCHAR(100) NOT NULL,
    dni NVARCHAR(20) NOT NULL UNIQUE,
    telefono NVARCHAR(20),
    estado BIT NOT NULL DEFAULT 1,
    fecha_creacion DATETIME2 NOT NULL DEFAULT GETDATE(),
    fecha_edicion DATETIME2 NOT NULL DEFAULT GETDATE()
);
GO

-- Crear índices para mejorar el rendimiento
CREATE INDEX idx_clientes_estado ON clientes(estado);
CREATE INDEX idx_clientes_dni ON clientes(dni);
GO

-- Insertar algunos datos de ejemplo
INSERT INTO clientes (nombre, apellido, dni, telefono, estado) VALUES
('Juan', 'Pérez', '12345678', '999111222', 1),
('María', 'González', '87654321', '999333444', 1),
('Carlos', 'Rodríguez', '11223344', '999555666', 1),
('Ana', 'Martínez', '44332211', '999777888', 0);
GO
