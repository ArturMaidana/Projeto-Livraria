<?php
// config/funcoes.php
require_once('conexao.php');

// Função para exibir mensagens
function exibirMensagem() {
    if (isset($_SESSION['mensagem'])) {
        $classe = $_SESSION['tipo'] == 'erro' ? 'error' : 'success';
        echo "<div class='box-message $classe'>" . $_SESSION['mensagem'] . "</div>";
        unset($_SESSION['mensagem']);
        unset($_SESSION['tipo']);
    }
}

// Funções para Categorias
function listarCategorias($conexao) {
    $sql = "SELECT * FROM categorias ORDER BY nome";
    $resultado = mysqli_query($conexao, $sql);
    return $resultado;
}

function buscarCategoria($conexao, $id) {
    if (!is_numeric($id) || $id <= 0) {
        return null;
    }

    $id_limpo = mysqli_real_escape_string($conexao, $id);
    $sql = "SELECT * FROM categorias WHERE id = '$id_limpo'";
    $resultado = mysqli_query($conexao, $sql);

    if (!$resultado || mysqli_num_rows($resultado) === 0) {
        return null;
    }

    return mysqli_fetch_assoc($resultado);
}

function cadastrarCategoria($conexao, $nome, $descricao) {
    // Sanitizar os dados
    $nome = mysqli_real_escape_string($conexao, trim($nome));
    $descricao = mysqli_real_escape_string($conexao, trim($descricao));
    
    // Validar se o nome não está vazio
    if (empty($nome)) {
        $_SESSION['mensagem'] = "O nome da categoria é obrigatório.";
        $_SESSION['tipo'] = 'erro';
        return false;
    }
    
    // Verificar se já existe uma categoria com este nome
    $sql_verificar = "SELECT id FROM categorias WHERE nome = '$nome'";
    $resultado = mysqli_query($conexao, $sql_verificar);
    
    if ($resultado && mysqli_num_rows($resultado) > 0) {
        $_SESSION['mensagem'] = "Já existe uma categoria com o nome '$nome'. Por favor, escolha outro nome.";
        $_SESSION['tipo'] = 'erro';
        return false;
    }
    
    // Se não existe, proceder com o cadastro
    $sql = "INSERT INTO categorias (nome, descricao) VALUES ('$nome', '$descricao')";
    
    if (mysqli_query($conexao, $sql)) {
        $_SESSION['mensagem'] = "Categoria '$nome' cadastrada com sucesso!";
        $_SESSION['tipo'] = 'sucesso';
        return true;
    } else {
        $_SESSION['mensagem'] = "Erro ao cadastrar categoria: " . mysqli_error($conexao);
        $_SESSION['tipo'] = 'erro';
        return false;
    }
}

function atualizarCategoria($conexao, $id, $nome, $descricao) {
    // Sanitizar os dados
    $nome = mysqli_real_escape_string($conexao, trim($nome));
    $descricao = mysqli_real_escape_string($conexao, trim($descricao));
    
    // Validar se o nome não está vazio
    if (empty($nome)) {
        $_SESSION['mensagem'] = "O nome da categoria é obrigatório.";
        $_SESSION['tipo'] = 'erro';
        return false;
    }
    
    // Verificar se já existe outra categoria com este nome (excluindo a atual)
    $sql_verificar = "SELECT id FROM categorias WHERE nome = '$nome' AND id != $id";
    $resultado = mysqli_query($conexao, $sql_verificar);
    
    if ($resultado && mysqli_num_rows($resultado) > 0) {
        $_SESSION['mensagem'] = "Já existe outra categoria com o nome '$nome'. Por favor, escolha outro nome.";
        $_SESSION['tipo'] = 'erro';
        return false;
    }
    
    // Se não existe, proceder com a atualização
    $sql = "UPDATE categorias SET nome = '$nome', descricao = '$descricao' WHERE id = $id";
    
    if (mysqli_query($conexao, $sql)) {
        $_SESSION['mensagem'] = "Categoria '$nome' atualizada com sucesso!";
        $_SESSION['tipo'] = 'sucesso';
        return true;
    } else {
        $_SESSION['mensagem'] = "Erro ao atualizar categoria: " . mysqli_error($conexao);
        $_SESSION['tipo'] = 'erro';
        return false;
    }
}

function excluirCategoria($conexao, $id) {
    // Verificar se o ID é válido
    if (!is_numeric($id) || $id <= 0) {
        $_SESSION['mensagem'] = "ID de categoria inválido.";
        $_SESSION['tipo'] = 'erro';
        return false;
    }

    // Buscar dados da categoria para mostrar o nome na mensagem
    $categoria = buscarCategoria($conexao, $id);
    if (!$categoria) {
        $_SESSION['mensagem'] = "Categoria não encontrada.";
        $_SESSION['tipo'] = 'erro';
        return false;
    }

    $nome_categoria = $categoria['nome'];

    // Verificar se existem livros associados a esta categoria
    $id_limpo = mysqli_real_escape_string($conexao, $id);
    $sql_verificar = "SELECT COUNT(*) as total FROM livros WHERE categoria_id = '$id_limpo'";
    $resultado = mysqli_query($conexao, $sql_verificar);
    
    if ($resultado) {
        $dados = mysqli_fetch_assoc($resultado);
        if ($dados['total'] > 0) {
            $_SESSION['mensagem'] = "Não é possível excluir a categoria '$nome_categoria' pois existem {$dados['total']} livro(s) vinculado(s) a ela. Primeiro mova ou exclua os livros desta categoria.";
            $_SESSION['tipo'] = 'erro';
            return false;
        }
    } else {
        $_SESSION['mensagem'] = "Erro ao verificar livros vinculados: " . mysqli_error($conexao);
        $_SESSION['tipo'] = 'erro';
        return false;
    }

    // Excluir a categoria
    $sql_excluir = "DELETE FROM categorias WHERE id = '$id_limpo'";
    if (mysqli_query($conexao, $sql_excluir)) {
        $_SESSION['mensagem'] = "Categoria '$nome_categoria' excluída com sucesso!";
        $_SESSION['tipo'] = 'sucesso';
        return true;
    } else {
        $_SESSION['mensagem'] = "Erro ao excluir categoria: " . mysqli_error($conexao);
        $_SESSION['tipo'] = 'erro';
        return false;
    }
}
// Funções para Livros
function listarLivros($conexao) {
    $sql = "SELECT l.*, c.nome as categoria_nome 
            FROM livros l 
            LEFT JOIN categorias c ON l.categoria_id = c.id 
            ORDER BY l.titulo";
    
    $resultado = mysqli_query($conexao, $sql);
    
    // Adicione verificação de erro
    if (!$resultado) {
        echo "Erro na consulta: " . mysqli_error($conexao);
        return false;
    }
    
    return $resultado;
}

function buscarLivro($conexao, $id) {
    // Verificar se o ID é válido
    if (!is_numeric($id) || $id <= 0) {
        error_log("ID inválido: " . $id);
        return null;
    }

    // Usar a MESMA query da listarLivros() mas filtrando por ID
    $id_limpo = mysqli_real_escape_string($conexao, $id);
    
    $sql = "SELECT l.*, c.nome as categoria_nome 
            FROM livros l 
            LEFT JOIN categorias c ON l.categoria_id = c.id 
            WHERE l.id = '$id_limpo'";

    $resultado = mysqli_query($conexao, $sql);

    if (!$resultado) {
        error_log("Erro na busca do livro: " . mysqli_error($conexao));
        return null;
    }

    if (mysqli_num_rows($resultado) > 0) {
        return mysqli_fetch_assoc($resultado);
    } else {
        error_log("Nenhum livro encontrado com ID: " . $id_limpo);
        return null;
    }
}

function cadastrarLivro($conexao, $dados, $arquivo) {
    // Sanitizar dados
    $titulo = mysqli_real_escape_string($conexao, $dados['titulo']);
    $autor = mysqli_real_escape_string($conexao, $dados['autor']);
    $isbn = mysqli_real_escape_string($conexao, $dados['isbn']);
    $ano = mysqli_real_escape_string($conexao, $dados['ano']);
    $categoria_id = mysqli_real_escape_string($conexao, $dados['categoria_id']);
    $descricao = mysqli_real_escape_string($conexao, $dados['descricao']);
    $status = mysqli_real_escape_string($conexao, $dados['status']);
    
    // Processar upload da imagem
    $nome_imagem = processarUploadImagem($arquivo);
    
    if ($nome_imagem === false) {
        return false;
    }
    
    $sql = "INSERT INTO livros (titulo, autor, isbn, ano, categoria_id, descricao, status, imagem) 
            VALUES ('$titulo', '$autor', '$isbn', '$ano', '$categoria_id', '$descricao', '$status', '$nome_imagem')";
    
    return mysqli_query($conexao, $sql);
}

function processarUploadImagem($arquivo) {
   $pasta_destino = $_SERVER['DOCUMENT_ROOT'] . '/livraria/uploads/capas-livros/';
    
    if (!is_dir($pasta_destino)) {
        mkdir($pasta_destino, 0777, true);
    }
    
    // Verificar se houve upload
     if ($arquivo['error'] !== UPLOAD_ERR_OK) {
        return "default.jpg"; // Imagem padrão
    }
    
    // Validar tipo de arquivo
    $tipos_permitidos = ['image/jpeg', 'image/png', 'image/gif'];
    $tipo_arquivo = mime_content_type($arquivo['tmp_name']);
    
    if (!in_array($tipo_arquivo, $tipos_permitidos)) {
        $_SESSION['mensagem'] = "Tipo de arquivo não permitido. Use apenas JPG, PNG ou GIF.";
        $_SESSION['tipo'] = 'erro';
        return false;
    }
    
    // Gerar nome único para o arquivo
    $extensao = pathinfo($arquivo['name'], PATHINFO_EXTENSION);
    $nome_arquivo = uniqid() . '.' . $extensao;
    $caminho_completo = $pasta_destino . $nome_arquivo;
    
    // Mover arquivo para o diretório de uploads
    if (move_uploaded_file($arquivo['tmp_name'], $caminho_completo)) {
        return $nome_arquivo;
    } else {
        $_SESSION['mensagem'] = "Erro ao fazer upload da imagem.";
        $_SESSION['tipo'] = 'erro';
        return false;
    }
}

function atualizarLivro($conexao, $id, $dados, $arquivo = null) {
    // Sanitizar dados
    $titulo = mysqli_real_escape_string($conexao, $dados['titulo']);
    $autor = mysqli_real_escape_string($conexao, $dados['autor']);
    $isbn = mysqli_real_escape_string($conexao, $dados['isbn']);
    $ano = mysqli_real_escape_string($conexao, $dados['ano']);
    $categoria_id = mysqli_real_escape_string($conexao, $dados['categoria_id']);
    $descricao = mysqli_real_escape_string($conexao, $dados['descricao']);
    $status = mysqli_real_escape_string($conexao, $dados['status']);
    
    $sql = "UPDATE livros SET 
            titulo = '$titulo', 
            autor = '$autor', 
            isbn = '$isbn', 
            ano = '$ano', 
            categoria_id = '$categoria_id', 
            descricao = '$descricao', 
            status = '$status'";
    
    // Se uma nova imagem foi enviada
    if ($arquivo && $arquivo['error'] === UPLOAD_ERR_OK) {
        $nome_imagem = processarUploadImagem($arquivo);
        if ($nome_imagem !== false) {
            // Excluir imagem antiga
            $livro = buscarLivro($conexao, $id);
            if ($livro['imagem'] !== 'default.jpg') {
                unlink("../uploads/capas-livros/" . $livro['imagem']);
            }
            
            $sql .= ", imagem = '$nome_imagem'";
        }
    }
    
    $sql .= " WHERE id = $id";
    
    return mysqli_query($conexao, $sql);
}

function excluirLivro($conexao, $id) {
    // Buscar livro para excluir a imagem
    $livro = buscarLivro($conexao, $id);
    
    if ($livro && $livro['imagem'] !== 'default.jpg') {
        $caminho_imagem = $_SERVER['DOCUMENT_ROOT'] . '/livraria/uploads/capas-livros/' . $livro['imagem'];
        if (file_exists($caminho_imagem)) {
            unlink($caminho_imagem);
        }
    }
    
    $sql = "DELETE FROM livros WHERE id = $id";
    return mysqli_query($conexao, $sql);
}

?>