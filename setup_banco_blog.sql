.open banco_blog.db
.mode column

DROP TABLE blog;
CREATE TABLE blog (
    id INTEGER NOT NULL PRIMARY KEY,
    nome TEXT,
    autor TEXT,
    email_adm TEXT
);

INSERT INTO blog (nome, autor, email_adm)
VALUES ('Blog TI 26', 'prof.','prof@senacrs.com.br');

DROP TABLE posts;
CREATE TABLE posts (
    id INTEGER NOT NULL PRIMARY KEY,
    titulo TEXT,
    autor TEXT,
    texto TEXT
);

INSERT INTO posts (titulo, autor, texto)
VALUES ('Primeiro Post', 'prof.', 'Este é um post de exemplo. Você pode apagar ele quando quiser.');

INSERT INTO posts (titulo, autor, texto)
VALUES ('Segundo Post', 'prof.', 'Mais um post de exemplo.');
