<?php
// Recebo o id do post a ser editado
$id_post = $_GET['id'];

// Conectamos com o banco de dados
$string_de_conexao = "sqlite:banco_blog.db";

$conn = new PDO($string_de_conexao);

# SELECT usando id como filtro (vamos receber apenas um post, o que queremos editar)
$sql_dados_posts = "
SELECT id, titulo, autor, texto
FROM posts
WHERE id = $id_post;
";

//Rodamos a consulta
//result_set contém as linhas de resposta

$result_set_posts = $conn->query($sql_dados_posts);

// Pegamos os dados do post
$um_post = $result_set_posts->fetch(PDO::FETCH_ASSOC);

$titulo = $um_post['titulo'];
$autor = $um_post['autor'];
$texto = $um_post['texto'];

// Exibimos os dados do registro (deste post que estamos editando)

?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Post</title>
    <link rel="stylesheet" href="https://cdn.simplecss.org/simple.css">
</head>
<body>
    <header>
        <h1>Blog TI 26</h1>            
        <nav>
            <a href="index.php">Home</a>
            <a href="novo-post.html">Novo Post</a>
        </nav>
    </header>
    <h2>Editar Post</h2>
    <form action="ctrl-atualizar-post.php" method="post">
        <label>Título:</label>
        <input name="posts_titulo" value="<?=$titulo?>"><!--No PHP recebemos como $_POST['posts_titulo']-->
        <label>Autor:</label>
        <input name="posts_autor" value="<?=$autor?>"><!--No PHP recebemos como $_POST['posts_autor']-->
        <label>Texto</label>
        <textarea name="posts_texto"><?=$texto?></textarea> 
        <input type="hidden" name="posts_id" value="<?=$id_post?>">

        <input type="submit" value = "Atualizar">
    </form>
</body>
</html>