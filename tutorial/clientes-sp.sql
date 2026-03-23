.open chinook.db
.mode column
.output clientes-sp.txt

SELECT FirstName, LastName, City
FROM customers
WHERE City NOT IN (
    'São Paulo',
    'Brasília',
    'São José dos Campos',
    'Paris',
    'Santiago',
    'New York',
    'Rio de Janeiro'
    )
ORDER BY FirstName ASC;