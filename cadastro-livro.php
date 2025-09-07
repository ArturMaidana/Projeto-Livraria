<?php
// cadastro-livro.php
require_once('config/conexao.php');
require_once('config/funcoes.php');

$conexao = conectarBanco();

// Processar formulário se for submetido
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $dados = array(
        'titulo' => $_POST['titulo'],
        'autor' => $_POST['autor'],
        'isbn' => $_POST['isbn'],
        'ano' => $_POST['ano'],
        'categoria_id' => $_POST['categoria_id'],
        'descricao' => $_POST['descricao'],
        'status' => $_POST['status']
    );
    
    if (cadastrarLivro($conexao, $dados, $_FILES['imagem'])) {
        $_SESSION['mensagem'] = "Livro cadastrado com sucesso!";
        $_SESSION['tipo'] = 'success';
        header('Location: index.php');
        exit();
    }
}

$categorias = listarCategorias($conexao);
?>

<?php include('includes/header.php'); ?>

<h2 class="section-title">Cadastrar Novo Livro</h2>

<div class="form-section">
    <form action="cadastro-livro.php" method="POST" enctype="multipart/form-data">
        <div class="form-group">
            <label for="titulo">Título *</label>
            <input type="text" id="titulo" name="titulo" required>
        </div>
        
        <div class="form-group">
            <label for="autor">Autor *</label>
            <input type="text" id="autor" name="autor" required>
        </div>
        
        <div class="form-group">
            <label for="isbn">ISBN *</label>
            <input type="text" id="isbn" name="isbn" required>
        </div>
        
        <div class="form-group">
            <label for="ano">Ano de Publicação *</label>
            <input type="number" id="ano" name="ano" min="1000" max="<?php echo date('Y'); ?>" required>
        </div>
        
        <div class="form-group">
            <label for="categoria_id">Categoria</label>
            <select id="categoria_id" name="categoria_id">
                <option value="">Selecione uma categoria</option>
                <?php while ($categoria = mysqli_fetch_assoc($categorias)): ?>
                    <option value="<?php echo $categoria['id']; ?>"><?php echo $categoria['nome']; ?></option>
                <?php endwhile; ?>
            </select>
        </div>
        
        <div class="form-group">
            <label for="descricao">Descrição</label>
            <textarea id="descricao" name="descricao" rows="4"></textarea>
        </div>
        
        <div class="form-group">
            <label for="status">Status</label>
            <select id="status" name="status">
                <option value="disponivel">Disponível</option>
                <option value="emprestado">Emprestado</option>
                <option value="manutencao">Manutenção</option>
            </select>
        </div>
        
        <div class="form-group">
            <label for="imagem">Capa do Livro</label>
            <input type="file" id="imagem" name="imagem" accept="image/*">
        </div>
        
        <button type="submit" class="btn-primary">Cadastrar Livro</button>
        <a href="index.php" class="btn-secondary">Cancelar</a>
    </form>
</div>

<?php include('includes/footer.php'); ?>