<?php
// Verifica se foi fornecido um ID válido para exclusão
if (isset($_GET['id']) && !empty($_GET['id'])) {
    // Inclui o arquivo de configuração do banco de dados e as funções CRUD
    require_once 'livros.php';

    // Obtém o ID do livro a ser excluído
    $livro_id = $_GET['id'];

    // Chama a função para excluir o livro pelo ID
    deleteLivro($livro_id);

    // Redireciona de volta para a página inicial após a exclusão
    header("Location: index.php");
    exit();
} else {
    // Se nenhum ID válido foi fornecido, redireciona para a página inicial ou outra página apropriada
    header("Location: index.php");
    exit();
}
?>

