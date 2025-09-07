<?php
// listagem-livros.php
require_once('config/conexao.php');
require_once('config/funcoes.php');

$conexao = conectarBanco();

// Buscar livros APENAS para a listagem (não usar o mesmo da sidebar)
$livros_listagem = listarLivros($conexao);
$total_livros = mysqli_num_rows($livros_listagem);
?>

<?php include('includes/header.php'); ?>

<h2 class="section-title">Todos os Livros (<?php echo $total_livros; ?>)</h2>

<?php if ($total_livros > 0): ?>
<div class="library-grid">
    <?php 
    // Usar a variável CORRETA para a listagem
    while ($livro = mysqli_fetch_assoc($livros_listagem)): 
        if (!is_array($livro)) continue;
        
        $status_class = $livro['status'];
        $status_text = ucfirst($livro['status']);
    ?>
    <article class="book-card">
        <header class="book-header">
            <div>
                <h3><?php echo htmlspecialchars($livro['titulo']); ?></h3>
                <p><?php echo htmlspecialchars($livro['autor']); ?></p>
            </div>
            <span class="status <?php echo $status_class; ?>"><?php echo $status_text; ?></span>
        </header>
        <ul class="book-details">
            <li><strong>Ano:</strong> <?php echo $livro['ano']; ?></li>
            <li><strong>ISBN:</strong> <?php echo htmlspecialchars($livro['isbn']); ?></li>
            <li><strong>Categoria:</strong> <?php echo htmlspecialchars($livro['categoria_nome'] ?? 'Sem categoria'); ?></li>
        </ul>
        <p class="book-description">
            <?php 
            $descricao = $livro['descricao'] ?? '';
            echo strlen($descricao) > 100 ? substr($descricao, 0, 100) . '...' : $descricao; 
            ?>
        </p>
        <footer class="book-actions">
            <a href="visualizar-livro.php?id=<?php echo $livro['id']; ?>" class="btn-secondary">
                <i class="bx bx-show"></i> Ver
            </a>
            <a href="editar-livro.php?id=<?php echo $livro['id']; ?>" class="btn-secondary">
                <i class="bx bx-edit"></i> Editar
            </a>
            <a href="excluir-livro.php?id=<?php echo $livro['id']; ?>" class="btn-secondary btn-icon" onclick="return confirm('Tem certeza que deseja excluir este livro?')">
                <i class="bx bx-trash"></i>
            </a>
        </footer>
    </article>
    <?php endwhile; ?>
</div>
<?php else: ?>
<div class="empty-state">
    <i class="bx bx-book" style="font-size: 48px; color: #ccc; margin-bottom: 16px;"></i>
    <h3>Nenhum livro cadastrado</h3>
    <p>Comece adicionando seu primeiro livro à biblioteca.</p>
    <a href="cadastro-livro.php" class="btn-primary">
        <i class="bx bx-plus"></i> Adicionar Primeiro Livro
    </a>
</div>
<?php endif; ?>

<?php include('includes/footer.php'); ?>