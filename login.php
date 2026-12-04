<?php
session_start();
require 'conexao.php';

if (isset($_SESSION['usuario_id'])) {
    header('Location: index.php');
    exit;
}

$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = trim($_POST['login'] ?? '');
    $senha = $_POST['senha'] ?? '';

    $stmt = $conn->prepare('SELECT id, login, senha FROM usuarios WHERE login = ?');
    $stmt->bind_param('s', $login);
    $stmt->execute();
    $usuario = $stmt->get_result()->fetch_assoc();

    if ($usuario && password_verify($senha, $usuario['senha'])) {
        session_regenerate_id(true);
        $_SESSION['usuario_id'] = $usuario['id'];
        $_SESSION['usuario_login'] = $usuario['login'];
        header('Location: index.php');
        exit;
    }
    $erro = 'Usuário ou senha inválidos.';
}

$titulo = 'Login';
include 'includes/cabecalho.php';
?>
<div class="card card-login">
  <h2>Acesso ao sistema</h2>
  <?php if ($erro): ?><p class="alerta erro"><?= htmlspecialchars($erro) ?></p><?php endif; ?>
  <form method="POST">
    <label>Usuário</label>
    <input type="text" name="login" required autofocus>
    <label>Senha</label>
    <input type="password" name="senha" required>
    <button type="submit" class="btn">Entrar</button>
  </form>
</div>
<?php include 'includes/rodape.php'; ?>
