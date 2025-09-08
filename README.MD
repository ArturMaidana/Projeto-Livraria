# 📚 BookManager - Sistema de Gerenciamento de Biblioteca

## 📋 Sobre o Projeto

Sistema completo para gerenciamento de biblioteca com cadastro de livros, categorias, empréstimos e relatórios. Desenvolvido em PHP, MySQL, HTML5, CSS3 e JavaScript.

## 🚀 Como Executar o Projeto Localmente

### 📥 Pré-requisitos

- **XAMPP** (Windows) ou **MAMP** (Mac) instalado
- **Git** (opcional, para clonar o repositório)
- Navegador web moderno

### 📦 Opção 1: Clonar via Git

```bash
# Abra o terminal/prompt de comando e execute:
cd C:\xampp\htdocs\

# Clone o repositório
git clone <URL_DO_REPOSITORIO> livraria

# Ou se preferir fazer download manual:
# 1. Faça o download do ZIP do projeto
# 2. Extraia na pasta: C:\xampp\htdocs\
# 3. Renomeie a pasta para 'livraria'
```

### 📁 Opção 2: Download Manual

1. **Faça o download** dos arquivos do projeto (ZIP)
2. **Extraia** os arquivos na pasta: `C:\xampp\htdocs\livraria\`
3. **Certifique-se** que a estrutura de pastas está assim:

```
C:\xampp\htdocs\livraria\
├── 📂 config/
├── 📂 includes/
├── 📂 css/
├── 📂 uploads/
├── 📄 index.php
├── 📄 cadastro-categoria.php
├── 📄 listagem-categorias.php
└── ... outros arquivos
```

### 🗄️ Configuração do Banco de Dados

1. **Inicie o XAMPP:**

   - Abra o XAMPP Control Panel
   - Inicie o **Apache** e **MySQL**
   - Clique em "Admin" do MySQL para abrir o phpMyAdmin

2. **Crie o Banco de Dados:**

   ```sql
   -- No phpMyAdmin, execute estas queries:
   CREATE DATABASE bookmanager;
   USE bookmanager;

   -- Tabela de categorias
   CREATE TABLE categorias (
       id INT PRIMARY KEY AUTO_INCREMENT,
       nome VARCHAR(100) NOT NULL UNIQUE,
       descricao TEXT,
       data_cadastro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
   );

   -- Tabela de livros
   CREATE TABLE livros (
       id INT PRIMARY KEY AUTO_INCREMENT,
       titulo VARCHAR(200) NOT NULL,
       autor VARCHAR(100) NOT NULL,
       isbn VARCHAR(20),
       ano INT,
       categoria_id INT,
       descricao TEXT,
       status ENUM('disponivel', 'emprestado', 'manutencao') DEFAULT 'disponivel',
       imagem VARCHAR(255) DEFAULT 'default.jpg',
       data_cadastro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
       FOREIGN KEY (categoria_id) REFERENCES categorias(id)
   );
   ```

3. **Configure a Conexão:**
   - Edite o arquivo `config/conexao.php` se necessário:
   ```php
   $servidor = "localhost";
   $usuario = "root";     // Padrão do XAMPP
   $senha = "";           // Vazio no XAMPP
   $banco = "bookmanager";
   ```

### 🌐 Acessando o Sistema

1. **Inicie os serviços** no XAMPP (Apache e MySQL)
2. **Abra seu navegador** e digite:

   ```
   http://localhost/livraria/
   ```

   ou

   ```
   http://localhost/livraria/index.php
   ```

3. **O sistema deve abrir** na página inicial do BookManager

## 🔧 Primeiros Passos

### 📝 Cadastrando Primeira Categoria

1. Acesse: `http://localhost/livraria/`
2. Clique em "Categorias" no menu lateral
3. Clique em "Nova Categoria"
4. Preencha os dados e salve

### 📖 Cadastrando Primeiro Livro

1. Clique em "Adicionar Livro" no menu
2. Preencha todos os campos obrigatórios
3. Selecione uma categoria existente
4. Faça o upload de uma capa (opcional)
5. Clique em "Cadastrar Livro"

## 🛠️ Funcionalidades Implementadas

- ✅ **CRUD Completo** de Livros e Categorias
- ✅ **Upload de imagens** para capas dos livros
- ✅ **Sistema de status** (Disponível, Emprestado, Manutenção)
- ✅ **Validações** contra duplicatas e dados inválidos
- ✅ **Interface responsiva** com sidebar e dashboard
- ✅ **Sessões** para mensagens de feedback
- ✅ **Estatísticas** em tempo real

## ❗ Troubleshooting (Soluções de Problemas)

### 🔴 Erro de Conexão com Banco

```php
// Verifique no config/conexao.php:
$servidor = "localhost";   // Deve ser 'localhost'
$usuario = "root";         // Usuário padrão XAMPP
$senha = "";               // Senha vazia no XAMPP
```

### 🔴 Página Não Encontrada (404)

- Certifique-se que os arquivos estão em `C:\xampp\htdocs\livraria\`
- Verifique se o Apache está rodando no XAMPP

### 🔴 Permissão de Upload

- A pasta `uploads/capas-livros/` deve ter permissão de escrita
- No Windows: Clique com botão direito → Propriedades → Segurança → Editar permissões

### 🔴 Erro de Sessão

- Se aparecer erro de "session already started", verifique se não há `session_start()` duplicado

## 📞 Suporte

Se encontrar problemas:

1. Verifique se **Apache** e **MySQL** estão iniciados no XAMPP
2. Confirme que os arquivos estão na pasta correta
3. Verifique as permissões da pasta `uploads/`

## 👥 Desenvolvedores

- **Artur Maidana**
- **Manuela Callejas**
- **Bruno Henrique**
- **Gustavo Capistrano**

---

**🎉 Pronto! Seu BookManager está funcionando localmente!**
