<?php
// listagem-livros.php
require_once('config/conexao.php');
require_once('config/funcoes.php');

$conexao = conectarBanco();

// Verificar se há filtro por categoria
$filtro_categoria = '';
$titulo_pagina = 'Todos os Livros';

if (isset($_GET['categoria_id']) && is_numeric($_GET['categoria_id'])) {
    $categoria_id = (int)$_GET['categoria_id'];
    $filtro_categoria = "WHERE l.categoria_id = $categoria_id";
    
    // Buscar nome da categoria para o título
    $categoria = buscarCategoria($conexao, $categoria_id);
    $titulo_pagina = $categoria ? 'Livros da Categoria: ' . $categoria['nome'] : 'Livros por Categoria';
}

// Buscar livros com filtro se existir
$sql = "SELECT l.*, c.nome as categoria_nome 
        FROM livros l 
        LEFT JOIN categorias c ON l.categoria_id = c.id 
        $filtro_categoria
        ORDER BY l.titulo";
        
$livros_listagem = mysqli_query($conexao, $sql);
$total_livros = mysqli_num_rows($livros_listagem);
?>

<?php include('includes/header.php'); ?>

<h2 class="section-title"><?php echo $titulo_pagina; ?> (<?php echo $total_livros; ?>)</h2>

<!-- Botão para voltar para todas as categorias -->
<?php if (isset($_GET['categoria_id'])): ?>
<a href="listagem-categorias.php" class="btn-secondary" style="margin-bottom: 20px;">
    <i class="bx bx-arrow-back"></i> Voltar para Todas as Categorias
</a>
<?php endif; ?>

<?php if ($total_livros > 0): ?>
<div class="library-grid">
    <?php 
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
    <h3>
        <?php if (isset($_GET['categoria_id'])): ?>
        Nenhum livro nesta categoria
        <?php else: ?>
        Nenhum livro cadastrado
        <?php endif; ?>
    </h3>
    <p>
        <?php if (isset($_GET['categoria_id'])): ?>
        Não há livros cadastrados nesta categoria.
        <?php else: ?>
        Comece adicionando seu primeiro livro à biblioteca.
        <?php endif; ?>
    </p>
    <a href="cadastro-livro.php" class="btn-primary">
        <i class="bx bx-plus"></i> Adicionar Livro
    </a>
</div>
<?php endif; ?>

<?php include('includes/footer.php'); ?>