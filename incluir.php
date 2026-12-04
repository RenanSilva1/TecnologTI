<?php
require 'verifica_sessao.php';
require 'conexao.php';

$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $telefone = trim($_POST['telefone'] ?? '');

    if ($nome === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erro = 'Informe um nome e um e-mail válido.';
    } else {
        $stmt = $conn->prepare('INSERT INTO clientes (nome, email, telefone) VALUES (?, ?, ?)');
        $stmt->bind_param('sss', $nome, $email, $telefone);
        $stmt->execute();
        header('Location: index.php?msg=' . urlencode('Cliente cadastrado com sucesso!'));
        exit;
    }
}

$titulo = 'Novo cliente';
include 'includes/cabecalho.php';
?>
<div class="card">
  <h2>Novo cliente</h2>
  <?php if ($erro): ?><p class="alerta erro"><?= htmlspecialchars($erro) ?></p><?php endif; ?>
  <form method="POST">
    <label>Nome</label>
    <input type="text" name="nome" maxlength="100" required value="<?= htmlspecialchars($_POST['nome'] ?? '') ?>">
    <label>E-mail</label>
    <input type="email" name="email" maxlength="100" required value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
    <label>Telefone</label>
    <input type="text" name="telefone" maxlength="20" value="<?= htmlspecialchars($_POST['telefone'] ?? '') ?>">
    <div class="linha">
      <button type="submit" class="btn">Salvar</button>
      <a class="btn btn-sec" href="index.php">Voltar</a>
    </div>
  </form>
</div>
<?php include 'includes/rodape.php'; ?>
