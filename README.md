# TecnologTI - Sistema CRUD de Clientes (PHP + MySQL)

Sistema web com login (usuário e senha) e CRUD completo de clientes: inclusão, visualização, alteração e exclusão.

## Tecnologias
PHP 8 · MySQL · XAMPP (Apache + MySQL) · HTML5/CSS3 · Git/GitHub · GitHub Actions (CI)

## Como executar
1. Instale o **XAMPP** e inicie **Apache** e **MySQL**.
2. Copie esta pasta para `C:\xampp\htdocs\crud-php` (Windows) ou `/opt/lampp/htdocs/crud-php` (Linux).
3. Abra `http://localhost/phpmyadmin`, vá em **Importar** e selecione o arquivo `banco.sql`.
4. (Opcional) Edite `config.php` para trocar o nome da empresa e os dados do banco.
5. Acesse `http://localhost/crud-php/login.php`.

**Login de teste:** usuário `admin` · senha `admin123`

## Estrutura
```
├── banco.sql              CREATE TABLE + usuário de teste
├── config.php             nome da empresa e dados do banco
├── conexao.php            conexão MySQLi
├── verifica_sessao.php    protege as páginas internas
├── login.php / logout.php autenticação
├── index.php              visualização (listagem)
├── incluir.php            inclusão
├── alterar.php            alteração
├── excluir.php            exclusão
├── includes/              cabeçalho e rodapé
├── css/estilo.css         estilos
└── .github/workflows/ci.yml   DevOps: Integração Contínua
```

## DevOps
A cada `push` ou `pull request` na branch `main`, o GitHub Actions instala o PHP e verifica a sintaxe de todos os arquivos `.php`.
