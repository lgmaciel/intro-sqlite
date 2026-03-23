.open 'banco_teste.db'

DROP TABLE usuarios;

CREATE TABLE IF NOT EXISTS usuarios
    (id     INTEGER,
    nome    TEXT,
    email   TEXT);

PRAGMA table_info('usuarios');

INSERT INTO usuarios (id, nome, email) VALUES (1, 'Amanda', 'manda@email.com');
INSERT INTO usuarios (id, nome, email) VALUES (2, 'Bianca', 'bibs@email.com');
INSERT INTO usuarios (id, nome, email) VALUES (3, 'Cláudia', 'cacau@email.com');
INSERT INTO usuarios (id, nome, email) VALUES (4, 'Daniela', 'dani@email.com');

SELECT * FROM usuarios;