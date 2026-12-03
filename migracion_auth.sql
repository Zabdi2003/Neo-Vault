-- Ejecuta DESPUÉS de migracion.sql, una sola vez, en el SQL Editor de TiDB Cloud.
CREATE TABLE IF NOT EXISTS usuarios (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(60) NOT NULL,
  email VARCHAR(120) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
ALTER TABLE coleccionables ADD COLUMN user_id INT NULL;
ALTER TABLE categorias ADD COLUMN user_id INT NULL;
-- Cada usuario tendrá sus propias categorías: el nombre ya no es único global
ALTER TABLE categorias DROP INDEX nombre;
ALTER TABLE categorias ADD UNIQUE KEY uq_usuario_nombre (user_id, nombre);
-- La primera cuenta que se registre se queda con los items y categorías que ya tienes.
