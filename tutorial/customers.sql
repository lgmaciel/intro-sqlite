-- Escreva uma consulta que mostre os Customers (nome completo, customerid e country) que sejam do Brazil
.open chinook.db
.mode column
SELECT  customerid as 'ID', 
        FirstName || ' ' ||  LastName AS 'Nome Completo',
        country AS 'País'
FROM Customers
WHERE country = 'Brazil';