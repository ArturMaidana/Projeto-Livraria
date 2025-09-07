<?php
// visualizar-livro.php

// Primeiro: processar tudo que precisa do banco
require_once('config/conexao.php');
require_once('config/funcoes.php');
$conexao_visualizar = conectarBanco();

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    $_SESSION['mensagem'] = "ID do livro inválido!";
    $_SESSION['tipo'] = 'erro';
    header('Location: listagem-livros.php');
    exit();
}

$id_visualizar = (int)$_GET['id'];
$livro_detalhe = buscarLivro($conexao_visualizar, $id_visualizar);

// Verificação robusta
if (!$livro_detalhe || !is_array($livro_detalhe) || empty($livro_detalhe['id'])) {
    $_SESSION['mensagem'] = "Livro não encontrado!";
    $_SESSION['tipo'] = 'erro';
    header('Location: listagem-livros.php');
    exit();
}

// Garantir que todos os campos existam
$livro_detalhe = array_merge([
    'titulo' => 'Título não disponível',
    'autor' => 'Autor desconhecido',
    'isbn' => 'Não informado',
    'ano' => 'Não informado',
    'categoria_nome' => 'Sem categoria',
    'descricao' => 'Nenhuma descrição disponível.',
    'status' => 'disponivel',
    'imagem' => 'default.jpg',
    'data_cadastro' => date('Y-m-d H:i:s')
], $livro_detalhe);

$status_class = $livro_detalhe['status'];
$status_text = ucfirst($livro_detalhe['status']);

// AGORA incluir o header
include('includes/header.php');
?>

<h2 class="section-title">Detalhes do Livro</h2>

<div class="book-detail-view">
   <div class="book-cover">
    <img src="/livraria/uploads/capas-livros/<?php echo $livro_detalhe['imagem']; ?>" alt="Capa de <?php echo htmlspecialchars($livro_detalhe['titulo']); ?>" style="max-width: 300px;">
</div>
    
    <div class="book-info">
        <h1><?php echo htmlspecialchars($livro_detalhe['titulo']); ?></h1>
        <p class="author">por <?php echo htmlspecialchars($livro_detalhe['autor']); ?></p>
        
        <div class="status-badge <?php echo $status_class; ?>"><?php echo $status_text; ?></div>
        
        <div class="book-meta">
            <p><strong>ISBN:</strong> <?php echo htmlspecialchars($livro_detalhe['isbn']); ?></p>
            <p><strong>Ano:</strong> <?php echo $livro_detalhe['ano']; ?></p>
            <p><strong>Categoria:</strong> <?php echo htmlspecialchars($livro_detalhe['categoria_nome']); ?></p>
            <p><strong>Data de Cadastro:</strong> <?php echo date('d/m/Y', strtotime($livro_detalhe['data_cadastro'])); ?></p>
        </div>
        
        <div class="book-description">
            <h3>Descrição</h3>
            <p><?php echo nl2br(htmlspecialchars($livro_detalhe['descricao'])); ?></p>
        </div>
        
        <div class="action-buttons">
            <a href="editar-livro.php?id=<?php echo $livro_detalhe['id']; ?>" class="btn-primary">
                <i class="bx bx-edit"></i> Editar Livro
            </a>
            <a href="excluir-livro.php?id=<?php echo $livro_detalhe['id']; ?>" class="btn-secondary" onclick="return confirm('Tem certeza que deseja excluir este livro?')">
                <i class="bx bx-trash"></i> Excluir Livro
            </a>
            <a href="listagem-livros.php" class="btn-secondary">
                <i class="bx bx-arrow-back"></i> Voltar para Listagem
            </a>
        </div>
    </div>
</div>

<?php include('includes/footer.php'); ?>