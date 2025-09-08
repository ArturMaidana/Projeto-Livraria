<?php

require_once('config/conexao.php');
require_once('config/funcoes.php');

// Verificar se o ID foi passado via GET
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $conexao = conectarBanco();
    $id = intval($_GET['id']);
    
    // Verificar se a categoria existe antes de tentar excluir
    $categoria = buscarCategoria($conexao, $id);
    
    if (!$categoria) {
        $_SESSION['mensagem'] = "Categoria não encontrada.";
        $_SESSION['tipo'] = 'erro';
        header('Location: listagem-categorias.php');
        exit();
    }
    
    // Excluir a categoria
    if (excluirCategoria($conexao, $id)) {
        $_SESSION['mensagem'] = "Categoria excluída com sucesso!";
        $_SESSION['tipo'] = 'sucesso';
    }
    
    fecharConexao($conexao);
    header('Location: listagem-categorias.php');
    exit();
} else {
    $_SESSION['mensagem'] = "ID da categoria não especificado.";
    $_SESSION['tipo'] = 'erro';
    header('Location: listagem-categorias.php');
    exit();
}
?>