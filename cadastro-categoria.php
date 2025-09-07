<?php
// cadastro-categoria.php
require_once('config/conexao.php');
require_once('config/funcoes.php');

$conexao = conectarBanco();

// Processar formulário se for submetido
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = mysqli_real_escape_string($conexao, $_POST['nome']);
    $descricao = mysqli_real_escape_string($conexao, $_POST['descricao']);
    
    if (cadastrarCategoria($conexao, $nome, $descricao)) {
        $_SESSION['mensagem'] = "Categoria cadastrada com sucesso!";
        $_SESSION['tipo'] = 'success';
        header('Location: listagem-categorias.php');
        exit();
    } else {
        $_SESSION['mensagem'] = "Erro ao cadastrar categoria!";
        $_SESSION['tipo'] = 'erro';
    }
}
?>

<?php include('includes/header.php'); ?>

<h2 class="section-title">Cadastrar Nova Categoria</h2>

<div class="form-section">
    <form action="cadastro-categoria.php" method="POST">
        <div class="form-group">
            <label for="nome">Nome da Categoria *</label>
            <input type="text" id="nome" name="nome" required>
        </div>
        
        <div class="form-group">
            <label for="descricao">Descrição</label>
            <textarea id="descricao" name="descricao" rows="4"></textarea>
        </div>
        
        <button type="submit" class="btn-primary">Cadastrar Categoria</button>
        <a href="listagem-categorias.php" class="btn-secondary">Cancelar</a>
    </form>
</div>

<?php include('includes/footer.php'); ?>