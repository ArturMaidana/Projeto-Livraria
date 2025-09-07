<?php
// listagem-categorias.php
require_once('config/conexao.php');
require_once('config/funcoes.php');

$conexao = conectarBanco();
$categorias = listarCategorias($conexao);
?>

<?php include('includes/header.php'); ?>

<h2 class="section-title">Categorias de Livros</h2>

<a href="cadastro-categoria.php" class="btn-primary" style="margin-bottom: 20px;">
    <i class="bx bx-plus"></i> Nova Categoria
</a>

<div class="library-grid">
    <?php while ($categoria = mysqli_fetch_assoc($categorias)): ?>
    <article class="book-card">
        <header class="book-header">
            <div>
                <h3><?php echo $categoria['nome']; ?></h3>
                <p><?php echo date('d/m/Y', strtotime($categoria['data_cadastro'])); ?></p>
            </div>
        </header>
        
        <p class="book-description">
            <?php echo strlen($categoria['descricao']) > 150 ? substr($categoria['descricao'], 0, 150) . '...' : $categoria['descricao']; ?>
        </p>
        
        <footer class="book-actions">
            <a href="#" class="btn-secondary">
                <i class="bx bx-show"></i> Ver Livros
            </a>
            <a href="#" class="btn-secondary">
                <i class="bx bx-edit"></i> Editar
            </a>
            <a href="#" class="btn-secondary btn-icon" onclick="return confirm('Tem certeza que deseja excluir esta categoria?')">
                <i class="bx bx-trash"></i>
            </a>
        </footer>
    </article>
    <?php endwhile; ?>
</div>

<?php include('includes/footer.php'); ?>