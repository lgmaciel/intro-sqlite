.open chinook.db
.mode column
.output faixas-album.txt

SELECT
    name,
    milliseconds,
    albumid

FROM
    tracks
ORDER BY
    albumid ASC,
    milliseconds DESC;