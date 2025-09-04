<?php
// Verifica se o parâmetro termo_busca foi enviado via GET
if(isset($_GET['termo_busca'])) {
    // Sanitize o termo de busca para evitar injeção de SQL (consulte https://www.php.net/manual/en/function.filter-input.php)
    $termo_busca = filter_input(INPUT_GET, 'termo_busca', 513);

    // Conecte-se ao seu banco de dados e execute a consulta de busca
    // Substitua este trecho de código com a lógica específica do seu banco de dados e da consulta de busca

    // Exemplo de consulta de busca em um banco de dados MySQL
    $dsn = 'mysql:host=localhost;dbname=biblioteca';
    $username = 'root';
    $password = '';

    try {
        $pdo = new PDO($dsn, $username, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // Consulta de busca
        $sql = "SELECT * FROM livros WHERE titulo LIKE '%$termo_busca%' OR autor LIKE '%$termo_busca%'";
        $stmt = $pdo->query($sql);
        $livros = $stmt->fetchAll(PDO::FETCH_ASSOC);

    } catch (PDOException $e) {
        die('Erro ao conectar ao banco de dados: ' . $e->getMessage());
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado da Busca</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h2>Resultados da Busca</h2>
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Título</th>
                    <th>Autor</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Verifica se há resultados da busca
                if(isset($livros)) {
                    foreach ($livros as $livro) {
                        echo "<tr>";
                        echo "<td>{$livro['id']}</td>";
                        echo "<td>{$livro['titulo']}</td>";
                        echo "<td>{$livro['autor']}</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='3'>Nenhum resultado encontrado.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</body>
</html>
