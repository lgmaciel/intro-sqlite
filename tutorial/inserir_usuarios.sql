.open banco_teste.db

INSERT INTO usuarios (id, nome, email)
VALUES (5, 'Erica', 'kika@email.com');

SELECT id, nome, email
    FROM usuarios
    WHERE id = 5;