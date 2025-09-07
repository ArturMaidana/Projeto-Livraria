<?php

session_start();

define('DB_HOST', 'localhost');
define('DB_NAME', 'livraria');
define('DB_USER', 'root');
define('DB_PASS', '');

function conectarBanco(){
    $conexao = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

    if(!$conexao){
        die("Erro na conexão: " . mysqli_connect_error());
    }

    mysqli_set_charset($conexao, 'utf8');
    return $conexao;
}

function fecharConexao($conexao){
    mysqli_close($conexao);
}

?>