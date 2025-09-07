<?php
// index.php
require_once('config/conexao.php');
require_once('config/funcoes.php');

$conexao = conectarBanco();
$livros = listarLivros($conexao);
$categorias = listarCategorias($conexao);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BookManager - Sistema de Gerenciamento</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <!-- Cabeçalho Superior -->
    <header class="top-header">
        <div class="logo">
            <i class="bx bxs-book-bookmark"></i>
            <div class="logo-text">
                <h1>BookManager</h1>
                <p>Sistema de Gerenciamento</p>
            </div>
        </div>
        <div class="search-bar">
            <i class="bx bx-search"></i>
            <input type="text" placeholder="Buscar livros, autores..." id="buscarLivro">
        </div>
        <div class="user-actions">
            <a href="#"><i class="bx bx-bell"></i></a>
            <a href="#"><i class="bx bx-user-circle"></i></a>
        </div>
    </header>

    <!-- Barra Lateral -->
    <aside class="sidebar">
        <nav class="main-menu">
            <p class="menu-title">MENU PRINCIPAL</p>
            <ul>
                <li class="active">
                    <a href="index.php"><i class="bx bx-home-alt"></i> Dashboard</a>
                </li>
                <li>
                    <a href="listagem-livros.php"><i class="bx bx-list-ul"></i> Todos os Livros</a>
                </li>
                <li>
                    <a href="cadastro-livro.php"><i class="bx bx-plus"></i> Adicionar Livro</a>
                </li>
                <li>
                    <a href="listagem-categorias.php"><i class="bx bx-category"></i> Categorias</a>
                </li>
                <li>
                    <a href="#"><i class="bx bx-bar-chart-alt-2"></i> Relatórios</a>
                </li>
            </ul>
        </nav>

        <section class="stats">
            <h2 class="stats-title">Estatísticas</h2>
            <?php
            $total_livros = mysqli_num_rows($livros);
            $disponiveis = 0;
            $emprestados = 0;
            
            mysqli_data_seek($livros, 0);
            while ($livro = mysqli_fetch_assoc($livros)) {
                if ($livro['status'] == 'disponivel') $disponiveis++;
                if ($livro['status'] == 'emprestado') $emprestados++;
            }
            ?>
            <div class="stat-item">
                <span>Total de Livros</span>
                <span class="stat-value"><?php echo $total_livros; ?></span>
            </div>
            <div class="stat-item">
                <span>Disponíveis</span>
                <span class="stat-value green"><?php echo $disponiveis; ?></span>
            </div>
            <div class="stat-item">
                <span>Emprestados</span>
                <span class="stat-value red"><?php echo $emprestados; ?></span>
            </div>
        </section>
    </aside>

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
                    // Verificação para evitar os erros
                    if (!is_array($livro)) {
                        continue;
                    }
                    
                    $contador++;
                    $status_class = $livro['status'];
                    $status_text = ucfirst($livro['status']);
                ?>
                <article class="featured-card">
                    <div class="card-icon-wrapper">
                        <img src="uploads/capas-livros/<?php echo $livro['imagem']; ?>" alt="Capa do livro <?php echo $livro['titulo']; ?>" style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                    <h3><?php echo $livro['titulo']; ?></h3>
                    <p><?php echo $livro['autor']; ?></p>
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
                            <h3><?php echo $livro['titulo']; ?></h3>
                            <p><?php echo $livro['autor']; ?></p>
                        </div>
                        <span class="status <?php echo $status_class; ?>"><?php echo $status_text; ?></span>
                    </header>
                    <ul class="book-details">
                        <li><strong>Ano:</strong> <?php echo $livro['ano']; ?></li>
                        <li><strong>ISBN:</strong> <?php echo $livro['isbn']; ?></li>
                        <li><strong>Categoria:</strong> <?php echo $livro['categoria_nome']; ?></li>
                    </ul>
                    <p class="book-description">
                        <?php echo strlen($livro['descricao']) > 100 ? substr($livro['descricao'], 0, 100) . '...' : $livro['descricao']; ?>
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
</body>
</html>

<?php
fecharConexao($conexao);
?>