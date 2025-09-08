<?php
// cadastro-categoria.php (NA RAIZ)
session_start();

require_once('config/conexao.php');
require_once('config/funcoes.php');

$conexao = conectarBanco();

// Processar formulário de cadastro
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome'];
    $descricao = $_POST['descricao'];
    
    // Usar a função cadastrarCategoria que já faz toda a validação
    if (cadastrarCategoria($conexao, $nome, $descricao)) {
        header('Location: listagem-categorias.php');
        exit();
    }
    // Se falhar, a mensagem de erro já foi definida na função
}
?>

<?php include('includes/header.php'); ?>

<main class="main-content">
    <div class="page-header">
        <h2 class="section-title">Cadastrar Nova Categoria</h2>
        <a href="listagem-categorias.php" class="btn-secondary">
            <i class="bx bx-arrow-back"></i> Voltar
        </a>
    </div>

    <?php exibirMensagem(); ?>

    <div class="form-section">
        <form method="POST">
            <div class="form-group">
                <label for="nome">Nome da Categoria *</label>
                <input type="text" id="nome" name="nome" 
                       value="<?php echo isset($_POST['nome']) ? htmlspecialchars($_POST['nome']) : ''; ?>" 
                       required maxlength="100" placeholder="Digite o nome da categoria">
                <small class="form-text">O nome deve ser único no sistema.</small>
            </div>
            
            <div class="form-group">
                <label for="descricao">Descrição</label>
                <textarea id="descricao" name="descricao" rows="4" 
                          placeholder="Digite a descrição da categoria"><?php echo isset($_POST['descricao']) ? htmlspecialchars($_POST['descricao']) : ''; ?></textarea>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn-primary">
                    <i class="bx bx-save"></i> Cadastrar Categoria
                </button>
                <a href="listagem-categorias.php" class="btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</main>

<?php include('includes/footer.php'); ?>