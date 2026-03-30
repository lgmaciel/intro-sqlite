<?php
// Conectamos com o banco de dados
$string_de_conexao = "sqlite:banco_blog.db";

$conn = new PDO($string_de_conexao);

$sql_dados_posts = "
SELECT id, titulo, autor
FROM posts
ORDER BY id DESC;
";

//Rodamos a consulta
//result_set contém as linhas de resposta

$result_set_posts = $conn->query($sql_dados_posts);

// Exibimos a listagem
?>

<!DOCTYPE html>
<html>

<head>
    <link rel="stylesheet" href="https://cdn.simplecss.org/simple.css">
</head>

<body>
    <h1>Listagem de Posts</h1>
    <table>
        <thead>
            <th>Autor</th>
            <th>Título</th>
            <th>Comando</th>
        </thead>

        <tbody>
            <!--Gerado dinamicamente-->
            <?php
            
            # Lemos linha por linha do result set, até retornar falso e sair do while
            while($um_post = $result_set_posts->fetch(PDO::FETCH_ASSOC)) {
                $titulo = $um_post['titulo'];
                $autor = $um_post['autor'];
                $id = $um_post['id'];

                # geramos a linha HTML com dados dinâmicos (que lemos do banco)
                $linha_com_post = "
                <tr>
                    <td>$autor</td>
                    <td>$titulo</td>
                    <td>
                        <a href='ctrl-apagar-post.php?id=$id'>X</a>
                        <a href='ctrl-editar-post.php?id=$id'>V</a>
                    </td>
                </tr>
                ";

                # enviamos a linha para o HTML/usuário/View
                echo $linha_com_post;
            }

            ?>
            <!--Fim-->
        <tbody>
    </table>
</body>
</html>