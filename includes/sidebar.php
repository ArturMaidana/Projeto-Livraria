<?php
// includes/sidebar.php

// Buscar estatísticas para a sidebar - usar nomes DIFERENTES
$livros_sidebar = listarLivros($conexao);
$total_livros_sidebar = mysqli_num_rows($livros_sidebar);
$disponiveis_sidebar = 0;
$emprestados_sidebar = 0;
$manutencao_sidebar = 0; // ← VARIÁVEL NOVA PARA MANUTENÇÃO

mysqli_data_seek($livros_sidebar, 0);
while ($livro_item = mysqli_fetch_assoc($livros_sidebar)) {
    if ($livro_item['status'] == 'disponivel') $disponiveis_sidebar++;
    if ($livro_item['status'] == 'emprestado') $emprestados_sidebar++;
    if ($livro_item['status'] == 'manutencao') $manutencao_sidebar++; // ← CONTADOR NOVO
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
        </ul>
    </nav>

    <section class="stats">
        <h2 class="stats-title">Estatísticas</h2>
        <div class="stat-item">
            <span>Total de Livros</span>
            <span class="stat-value"><?php echo $total_livros_sidebar; ?></span>
        </div>
        <div class="stat-item">
            <span>Disponíveis</span>
            <span class="stat-value green"><?php echo $disponiveis_sidebar; ?></span>
        </div>
        <div class="stat-item">
            <span>Emprestados</span>
            <span class="stat-value red"><?php echo $emprestados_sidebar; ?></span>
        </div>
        <div class="stat-item">
            <span>Manutenção</span>
            <span class="stat-value" style="color: #ff6b6b;"><?php echo $manutencao_sidebar; ?></span>
        </div>
    </section>
    
</aside>

