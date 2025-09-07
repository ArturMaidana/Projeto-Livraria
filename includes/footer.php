<?php
// includes/footer.php

// Altere também aqui se estiver usando conexão
if (isset($conexao)) {
    require_once(__DIR__ . '/../config/funcoes.php');
    fecharConexao($conexao);
}
?>