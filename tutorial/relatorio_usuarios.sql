-- Gera relatório de usuários em formato tabela
.open banco_teste.db
.mode table
.output 'relatorio_usuarios.txt'
SELECT nome, email FROM usuarios;
