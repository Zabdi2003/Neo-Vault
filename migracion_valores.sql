-- Opcional pero recomendado: convierte los valores viejos a las nuevas rarezas y estados.
UPDATE coleccionables SET rareza='Legendaria' WHERE rareza IN ('Mítica','Leyenda');
UPDATE coleccionables SET estado='Nuevo' WHERE estado IN ('Gem Mint 10','Near Mint 9','Nuevo en Caja (NIB)');
UPDATE coleccionables SET estado='Usado / Buen estado' WHERE estado IN ('Excelente','Usado / Buen Estado');
