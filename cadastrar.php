<?php include 'busca.php'; ?>

<?php
require_once 'livros.php';

// Processo de cadastro de livro
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = $_POST['titulo'];
    $autor = $_POST['autor'];

    // Verifica se o título e o autor não estão vazios antes de cadastrar
    if (!empty($titulo) && !empty($autor)) {
        createLivro($titulo, $autor);
        // Redireciona para a mesma página para exibir a lista atualizada e a mensagem de sucesso
        header("Location: cadastrar.php?success=true");
        exit();
    } else {
        echo "Título e autor são obrigatórios!";
    }
}

// Processo de exclusão de livro
if (isset($_GET['action']) && $_GET['action'] == 'excluir' && isset($_GET['id'])) {
    $id = $_GET['id'];
    deleteLivro($id);
    // Redireciona para a mesma página para exibir a lista atualizada após a exclusão
    header("Location: cadastrar.php");
    exit();
}
?>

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
                <h2>Cadastrar Livro</h2>
                <form action="cadastrar.php" method="POST">
                    <div class="mb-3">
                        <label for="titulo" class="form-label">Título:</label>
                        <input type="text" class="form-control" id="titulo" name="titulo">
                    </div>
                    <div class="mb-3">
                        <label for="autor" class="form-label">Autor:</label>
                        <input type="text" class="form-control" id="autor" name="autor">
                    </div>
                    <button type="submit" class="btn btn-primary">Cadastrar</button>
                </form>
            </div>
        </div>

        <div class="row mt-5">
            <div class="col-md-6">
                <h2>Listar Livros</h2>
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
                        $livros = readLivros();
                        foreach ($livros as $livro) {
                            echo "<tr>";
                            echo "<td>{$livro['id']}</td>";
                            echo "<td>{$livro['titulo']}</td>";
                            echo "<td>{$livro['autor']}</td>";
                            echo "<td><a href=\"cadastrar.php?action=excluir&id={$livro['id']}\" class=\"btn btn-danger\">Excluir</a></td>";
                            echo "</tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
