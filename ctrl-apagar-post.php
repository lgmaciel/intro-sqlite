<?php
$id_post = $_GET['id'];

// Conectamos com o banco de dados
$string_de_conexao = "sqlite:banco_blog.db";

$pdo = new PDO($string_de_conexao);

$sql = "
DELETE FROM posts
WHERE id = :id_post
";

$stmt = $pdo->prepare($sql);

// Passamos os valores antes de executar o comando
$stmt->bindValue(':id_post', $id_post);

// Apagamos o registro
$stmt->execute(); # aqui o DELETE é enviado ao banco

// Mostramos a listagem de posts para o usuário
// conferir que o post não está mais lá

require "listagem-posts.php";
?>