<?php
// listagem-categorias.php
session_start();

require_once('config/conexao.php');
require_once('config/funcoes.php');

$conexao = conectarBanco();
$categorias = listarCategorias($conexao);
?>

<?php include('./includes/header.php'); ?>

<h2 class="section-title">Categorias de Livros</h2>

<!-- Exibir mensagens de sucesso/erro -->
<?php exibirMensagem(); ?>

<a href="cadastro-categoria.php" class="btn-primary" style="margin-bottom: 20px;">
    <i class="bx bx-plus"></i> Nova Categoria
</a>

<div class="library-grid">
    <?php while ($categoria = mysqli_fetch_assoc($categorias)): ?>
    <article class="book-card">
        <header class="book-header">
            <div>
                <h3><?php echo htmlspecialchars($categoria['nome']); ?></h3>
                <p><?php echo date('d/m/Y', strtotime($categoria['data_cadastro'])); ?></p>
            </div>
        </header>
        
        <p class="book-description">
            <?php 
            $descricao = htmlspecialchars($categoria['descricao']);
            echo strlen($descricao) > 150 ? substr($descricao, 0, 150) . '...' : $descricao; 
            ?>
        </p>
        
        <footer class="book-actions">
            <a href="listagem-livros.php?categoria_id=<?php echo $categoria['id']; ?>" class="btn-secondary">
                <i class="bx bx-show"></i> Livros
            </a>
            <a href="editar-categoria.php?id=<?php echo $categoria['id']; ?>" class="btn-secondary">
                <i class="bx bx-edit"></i> Editar
            </a>
            <a href="excluir-categoria.php?id=<?php echo $categoria['id']; ?>" class="btn-secondary btn-excluir" onclick="return confirm('Tem certeza que deseja excluir esta categoria?');">
                <i class="bx bx-trash"></i> Excluir
            </a>
        </footer>
    </article>
    <?php endwhile; ?>
</div>

<?php include('./includes/footer.php'); ?>