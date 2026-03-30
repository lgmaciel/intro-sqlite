<?php
// 1. Receber dados do formulário

$titulo = $_POST['posts_titulo'];
$autor = $_POST['posts_autor'];
$texto = $_POST['posts_texto'];
$id = $_POST['posts_id'];

// 2. Montar instrução SQL (INSERT)

$sql = "
UPDATE posts
SET titulo = :titulo,
    autor = :autor,
    texto = :texto
WHERE id = :id_post;
";

// 3. Conectar com o banco

$pdo = new PDO("sqlite:banco_blog.db");

// 4. Prepared Statement
// pré-compilamos o SQL antes de enviar ao banco

$stmt = $pdo->prepare($sql);

// 5. Passamos os valores antes de executar o comando

$stmt->bindValue(':titulo', $titulo);
$stmt->bindValue(':autor', $autor);
$stmt->bindValue(':texto', $texto);
$stmt->bindValue(':id_post', $id);


// 6. Executamos o comando

$stmt->execute(); # aqui o UPDATE é enviado ao banco

// 7. Mostramos a listagem com o post atualizado
?>

<?php
require "listagem-posts.php";
?>