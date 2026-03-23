.open chinook.db
.mode column
.output faixas-albums.txt

SELECT tracks.TrackId, tracks.Name, tracks.AlbumId, albums.Title, artists.Name
FROM tracks
JOIN albums ON tracks.AlbumId = albums.AlbumId
JOIN artists ON albums.ArtistId = artists.ArtistId
WHERE artists.Name LIKE '%Stones';