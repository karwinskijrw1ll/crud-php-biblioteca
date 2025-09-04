<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD de Livros</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="row">
            <div class="col-md-6">
                <h2>Listar Livros</h2>
                <?php
                // Exibir mensagem de sucesso se existir
                if (isset($_GET['success']) && $_GET['success'] == 'true') {
                    echo '<div class="alert alert-success" role="alert">Livro cadastrado com sucesso!</div>';
                }
                ?>
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Título</th>
                            <th>Autor</th>
                            <th>Ação</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        require_once 'livros.php';
                        $livros = readLivros();
                        foreach ($livros as $livro) {
                            echo "<tr>";
                            echo "<td>{$livro['id']}</td>";
                            echo "<td>{$livro['titulo']}</td>";
                            echo "<td>{$livro['autor']}</td>";
                            echo "<td><a href=\"excluir.php?id={$livro['id']}\" class=\"btn btn-danger\">Excluir</a></td>";
                            echo "</tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
    // Redirecionar de volta para a página de cadastro após 3 segundos
    setTimeout(function(){
        window.location.href = 'cadastrar.php';
    }, 3000);
    </script>
</body>
</html>
