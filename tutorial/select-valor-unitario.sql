.open chinook.db
.mode column
.output valor-unitario.txt

SELECT name, composer, unitprice
FROM tracks
ORDER BY name ASC,
    composer ASC;