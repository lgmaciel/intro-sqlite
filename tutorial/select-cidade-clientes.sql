.open chinook.db
.mode column
.output cidade-clientes.txt
SELECT DISTINCT city AS 'Cidades dos Clientes'
FROM customers
ORDER BY city ASC;