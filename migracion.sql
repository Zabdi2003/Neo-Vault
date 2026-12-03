-- Ejecuta esto UNA vez en el SQL Editor de TiDB Cloud.
CREATE TABLE IF NOT EXISTS categorias (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(80) NOT NULL UNIQUE,
  icono VARCHAR(40) NOT NULL DEFAULT 'fa-cube',
  color VARCHAR(7) NOT NULL DEFAULT '#22d3ee',
  creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
INSERT IGNORE INTO categorias (nombre, icono, color) VALUES
 ('Cartas TCG','fa-clone','#22d3ee'),
 ('Figuras & Action Figures','fa-robot','#a78bfa'),
 ('Videojuegos Retro','fa-gamepad','#4ade80'),
 ('Sneakers & Moda','fa-shoe-prints','#fb7185'),
 ('Cómics & Mangas','fa-book-open','#fbbf24'),
 ('Monedas & Antigüedades','fa-coins','#f59e0b');
-- Recupera categorías que ya uses en tus items y no estén arriba
INSERT IGNORE INTO categorias (nombre) SELECT DISTINCT categoria FROM coleccionables WHERE categoria IS NOT NULL AND categoria <> '';

-- Nuevos campos (si alguno marca "Duplicate column", ya existe: sigue con el siguiente)
ALTER TABLE coleccionables ADD COLUMN precio_compra DECIMAL(12,2) NULL;
ALTER TABLE coleccionables ADD COLUMN estatus VARCHAR(12) NOT NULL DEFAULT 'coleccion';
