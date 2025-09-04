<?php
// Configurações do banco de dados
$dsn = 'mysql:host=localhost;dbname=biblioteca';
$username = 'root';
$password = '';

try {
    // Conexão com o banco de dados usando PDO
    $pdo = new PDO($dsn, $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die('Erro ao conectar: ' . $e->getMessage());
}

// Função para criar um novo livro
function createLivro($titulo, $autor) {
    global $pdo;
    $stmt = $pdo->prepare('INSERT INTO livros (titulo, autor) VALUES (?, ?)');
    $stmt->execute([$titulo, $autor]);
}

// Função para ler todos os livros
function readLivros() {
    global $pdo;
    $stmt = $pdo->query('SELECT * FROM livros');
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Função para atualizar um livro pelo ID
function updateLivro($id, $titulo, $autor) {
    global $pdo;
    $stmt = $pdo->prepare('UPDATE livros SET titulo = ?, autor = ? WHERE id = ?');
    $stmt->execute([$titulo, $autor, $id]);
}

// Função para deletar um livro pelo ID
function deleteLivro($id) {
    global $pdo;
    $stmt = $pdo->prepare('DELETE FROM livros WHERE id = ?');
    $stmt->execute([$id]);
}
?>
