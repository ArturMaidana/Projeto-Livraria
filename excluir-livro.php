<?php
// excluir-livro.php
require_once('config/conexao.php');
require_once('config/funcoes.php');

$conexao = conectarBanco();

if (!isset($_GET['id'])) {
    header('Location: index.php');
    exit();
}

$id = $_GET['id'];

// Verificar se o livro existe
$livro = buscarLivro($conexao, $id);
if (!$livro || !is_array($livro)) {
    $_SESSION['mensagem'] = "Livro não encontrado!";
    $_SESSION['tipo'] = 'erro';
    header('Location: index.php');
    exit();
}

// Processar exclusão
if (excluirLivro($conexao, $id)) {
    $_SESSION['mensagem'] = "Livro excluído com sucesso!";
    $_SESSION['tipo'] = 'success';
} else {
    $_SESSION['mensagem'] = "Erro ao excluir o livro!";
    $_SESSION['tipo'] = 'erro';
}

header('Location: listagem-livros.php');
exit();
?>