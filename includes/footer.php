<?php
// includes/footer.php

// Verificar se há conexão para fechar
if (isset($conexao)) {
    require_once(__DIR__ . '/../config/funcoes.php');
    fecharConexao($conexao);
}
?>

<!-- Footer Simples e Elegante -->
<footer class="main-footer">
    <div class="footer-content">
        <p>© UFMT - Universidade Federal de Mato Grosso | Artur Maidana, Manuela Callejas, Bruno Henrique, Gustavo Capistrano |</p>
    </div>
</footer>