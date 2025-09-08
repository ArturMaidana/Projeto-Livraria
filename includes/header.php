<?php
// includes/header.php

// SÓ conecta se não estiver conectado ainda
if (!isset($conexao)) {
    require_once(__DIR__ . '/../config/conexao.php');
    require_once(__DIR__ . '/../config/funcoes.php');
    $conexao = conectarBanco();
}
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
    <link rel="stylesheet" href="/livraria/css/style.css">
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

    <?php include('sidebar.php'); ?>

    <!-- Conteúdo Principal -->
    <main class="main-content">
        <?php exibirMensagem(); ?>