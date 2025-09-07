<?php
// editar-livro.php
require_once('config/conexao.php');
require_once('config/funcoes.php');

$conexao = conectarBanco();

if (!isset($_GET['id'])) {
    header('Location: index.php');
    exit();
}

$id = $_GET['id'];
$livro = buscarLivro($conexao, $id);
if (!$livro || !is_array($livro)) {
    $_SESSION['mensagem'] = "Livro não encontrado!";
    $_SESSION['tipo'] = 'erro';
    header('Location: index.php');
    exit();
}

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
    
    if (atualizarLivro($conexao, $id, $dados, $_FILES['imagem'])) {
        $_SESSION['mensagem'] = "Livro atualizado com sucesso!";
        $_SESSION['tipo'] = 'success';
        header('Location: visualizar-livro.php?id=' . $id);
        exit();
    }
}

$categorias = listarCategorias($conexao);
?>

<?php include('includes/header.php'); ?>

<h2 class="section-title">Editar Livro</h2>

<div class="form-section">
    <form action="editar-livro.php?id=<?php echo $id; ?>" method="POST" enctype="multipart/form-data">
        <div class="form-group">
            <label for="titulo">Título *</label>
            <input type="text" id="titulo" name="titulo" value="<?php echo $livro['titulo']; ?>" required>
        </div>
        
        <div class="form-group">
            <label for="autor">Autor *</label>
            <input type="text" id="autor" name="autor" value="<?php echo $livro['autor']; ?>" required>
        </div>
        
        <div class="form-group">
            <label for="isbn">ISBN *</label>
            <input type="text" id="isbn" name="isbn" value="<?php echo $livro['isbn']; ?>" required>
        </div>
        
        <div class="form-group">
            <label for="ano">Ano de Publicação *</label>
            <input type="number" id="ano" name="ano" value="<?php echo $livro['ano']; ?>" min="1000" max="<?php echo date('Y'); ?>" required>
        </div>
        
        <div class="form-group">
            <label for="categoria_id">Categoria</label>
            <select id="categoria_id" name="categoria_id">
                <option value="">Selecione uma categoria</option>
                <?php 
                mysqli_data_seek($categorias, 0);
                while ($categoria = mysqli_fetch_assoc($categorias)): 
                ?>
                    <option value="<?php echo $categoria['id']; ?>" <?php echo $categoria['id'] == $livro['categoria_id'] ? 'selected' : ''; ?>>
                        <?php echo $categoria['nome']; ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>
        
        <div class="form-group">
            <label for="descricao">Descrição</label>
            <textarea id="descricao" name="descricao" rows="4"><?php echo $livro['descricao']; ?></textarea>
        </div>
        
        <div class="form-group">
            <label for="status">Status</label>
            <select id="status" name="status">
                <option value="disponivel" <?php echo $livro['status'] == 'disponivel' ? 'selected' : ''; ?>>Disponível</option>
                <option value="emprestado" <?php echo $livro['status'] == 'emprestado' ? 'selected' : ''; ?>>Emprestado</option>
                <option value="manutencao" <?php echo $livro['status'] == 'manutencao' ? 'selected' : ''; ?>>Manutenção</option>
            </select>
        </div>
        
        <div class="form-group">
            <label for="imagem">Capa do Livro (Atual)</label>
            <?php if ($livro['imagem'] != 'default.jpg'): ?>
                <img src="uploads/capas-livros/<?php echo $livro['imagem']; ?>" alt="Capa atual" style="max-width: 200px; display: block; margin-bottom: 10px;">
            <?php endif; ?>
            <input type="file" id="imagem" name="imagem" accept="image/*">
            <small>Deixe em branco para manter a imagem atual</small>
        </div>
        
        <button type="submit" class="btn-primary">Atualizar Livro</button>
        <a href="visualizar-livro.php?id=<?php echo $id; ?>" class="btn-secondary">Cancelar</a>
    </form>
</div>

<?php include('includes/footer.php'); ?>