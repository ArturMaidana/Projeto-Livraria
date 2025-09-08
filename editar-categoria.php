<?php
// editar-categoria.php
session_start();

require_once('config/conexao.php');
require_once('config/funcoes.php');

// Verificar se o ID foi passado
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    $_SESSION['mensagem'] = "Categoria não especificada.";
    $_SESSION['tipo'] = 'erro';
    header('Location: listagem-categorias.php');
    exit();
}

$conexao = conectarBanco();
$id = intval($_GET['id']);
$categoria = buscarCategoria($conexao, $id);

// Verificar se a categoria existe
if (!$categoria) {
    $_SESSION['mensagem'] = "Categoria não encontrada.";
    $_SESSION['tipo'] = 'erro';
    header('Location: listagem-categorias.php');
    exit();
}

// Processar formulário de edição
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = mysqli_real_escape_string($conexao, trim($_POST['nome']));
    $descricao = mysqli_real_escape_string($conexao, trim($_POST['descricao']));
    
    // Validar campos
    if (empty($nome)) {
        $_SESSION['mensagem'] = "O nome da categoria é obrigatório.";
        $_SESSION['tipo'] = 'erro';
    } else {
        $sql = "UPDATE categorias SET nome = '$nome', descricao = '$descricao' WHERE id = $id";
        
        if (mysqli_query($conexao, $sql)) {
            $_SESSION['mensagem'] = "Categoria atualizada com sucesso!";
            $_SESSION['tipo'] = 'sucesso';
            header('Location: listagem-categorias.php');
            exit();
        } else {
            $_SESSION['mensagem'] = "Erro ao atualizar categoria: " . mysqli_error($conexao);
            $_SESSION['tipo'] = 'erro';
        }
    }
}

// Buscar categoria novamente para garantir dados atualizados
$categoria = buscarCategoria($conexao, $id);
?>

<?php include('includes/header.php'); ?>

<main class="main-content">
    <div class="page-header">
        <h2 class="section-title">Editar Categoria</h2>
        <a href="listagem-categorias.php" class="btn-secondary">
            <i class="bx bx-arrow-back"></i> Voltar
        </a>
    </div>

    <?php exibirMensagem(); ?>

    <div class="form-section">
        <form method="POST">
            <div class="form-group">
                <label for="nome">Nome da Categoria *</label>
                <input type="text" id="nome" name="nome" value="<?php echo htmlspecialchars($categoria['nome']); ?>" 
                       required maxlength="100" placeholder="Digite o nome da categoria">
            </div>
            
            <div class="form-group">
                <label for="descricao">Descrição</label>
                <textarea id="descricao" name="descricao" rows="4" 
                          placeholder="Digite a descrição da categoria"><?php echo htmlspecialchars($categoria['descricao']); ?></textarea>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn-primary">
                    <i class="bx bx-save"></i> Atualizar Categoria
                </button>
                <a href="listagem-categorias.php" class="btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</main>

<?php include('includes/footer.php'); ?>

<?php
// REMOVA esta linha - não feche a conexão aqui
// fecharConexao($conexao);
?>