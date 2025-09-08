<?php
// index.php
require_once('config/conexao.php');
require_once('config/funcoes.php');

$conexao = conectarBanco();
$livros = listarLivros($conexao);
$categorias = listarCategorias($conexao);

// Buscar estatísticas para o conteúdo principal
$total_livros = mysqli_num_rows($livros);
$disponiveis = 0;
$emprestados = 0;
$manutencao = 0;

mysqli_data_seek($livros, 0);
while ($livro = mysqli_fetch_assoc($livros)) {
    if ($livro['status'] == 'disponivel') $disponiveis++;
    if ($livro['status'] == 'emprestado') $emprestados++;
    if ($livro['status'] == 'manutencao') $manutencao++;
}

include('includes/header.php');
?>

<!-- Conteúdo Principal -->
<main class="main-content">
    <?php exibirMensagem(); ?>
    
    <section class="featured-books">
        <h2 class="section-title">Livros em Destaque</h2>
        <div class="featured-grid">
            <?php
            mysqli_data_seek($livros, 0);
            $contador = 0;
            while (($livro = mysqli_fetch_assoc($livros)) && $contador < 5) {
                if (!is_array($livro)) continue;
                
                $contador++;
                $status_class = $livro['status'];
                $status_text = ucfirst($livro['status']);
            ?>
            <article class="featured-card">
                <div class="card-icon-wrapper">
                    <img src="uploads/capas-livros/<?php echo $livro['imagem']; ?>" alt="Capa do livro <?php echo $livro['titulo']; ?>" style="width: 100%; height: 100%; object-fit: cover;">
                </div>
                <h3><?php echo htmlspecialchars($livro['titulo']); ?></h3>
                <p><?php echo htmlspecialchars($livro['autor']); ?></p>
                <div class="card-footer">
                    <span><i class="bx bx-calendar"></i> <?php echo $livro['ano']; ?></span>
                    <span class="status <?php echo $status_class; ?>"><?php echo $status_text; ?></span>
                </div>
            </article>
            <?php } ?>
        </div>
    </section>

    <section class="complete-library">
        <header class="library-header">
            <h2 class="section-title">
                Biblioteca Completa <small>(<?php echo $total_livros; ?> livros)</small>
            </h2>
            <a href="cadastro-livro.php" class="btn-primary">
                <i class="bx bx-plus"></i> Adicionar Novo Livro
            </a>
        </header>

        <div class="library-grid" id="lista-livros">
            <?php
            mysqli_data_seek($livros, 0);
            while ($livro = mysqli_fetch_assoc($livros)) {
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
                    <li><strong>Categoria:</strong> <?php echo htmlspecialchars($livro['categoria_nome']); ?></li>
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
            <?php } ?>
        </div>
    </section>
</main>

<!-- INCLUSÃO DO FOOTER -->
<?php include('includes/footer.php'); ?>

<script>
    // Função de busca em tempo real
    document.getElementById('buscarLivro').addEventListener('keyup', function() {
        const termo = this.value.toLowerCase();
        const livros = document.querySelectorAll('.book-card');
        
        livros.forEach(livro => {
            const titulo = livro.querySelector('h3').textContent.toLowerCase();
            const autor = livro.querySelector('p').textContent.toLowerCase();
            
            if (titulo.includes(termo) || autor.includes(termo)) {
                livro.style.display = 'flex';
            } else {
                livro.style.display = 'none';
            }
        });
    });
</script>