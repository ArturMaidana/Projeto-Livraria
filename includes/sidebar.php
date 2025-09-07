<?php
// includes/sidebar.php

// Buscar estatísticas para a sidebar
$livros = listarLivros($conexao);
$total_livros = mysqli_num_rows($livros);
$disponiveis = 0;
$emprestados = 0;

mysqli_data_seek($livros, 0);
while ($livro = mysqli_fetch_assoc($livros)) {
    if ($livro['status'] == 'disponivel') $disponiveis++;
    if ($livro['status'] == 'emprestado') $emprestados++;
}
?>

<!-- Barra Lateral -->
<aside class="sidebar">
    <nav class="main-menu">
        <p class="menu-title">MENU PRINCIPAL</p>
        <ul>
            <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>">
                <a href="/livraria/index.php"><i class="bx bx-home-alt"></i> Dashboard</a>
            </li>
            <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'listagem-livros.php' ? 'active' : ''; ?>">
                <a href="/livraria/listagem-livros.php"><i class="bx bx-list-ul"></i> Todos os Livros</a>
            </li>
            <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'cadastro-livro.php' ? 'active' : ''; ?>">
                <a href="/livraria/cadastro-livro.php"><i class="bx bx-plus"></i> Adicionar Livro</a>
            </li>
            <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'listagem-categorias.php' ? 'active' : ''; ?>">
                <a href="/livraria/listagem-categorias.php"><i class="bx bx-category"></i> Categorias</a>
            </li>
            <li>
                <a href="#"><i class="bx bx-bar-chart-alt-2"></i> Relatórios</a>
            </li>
        </ul>
    </nav>

    <section class="stats">
        <h2 class="stats-title">Estatísticas</h2>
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