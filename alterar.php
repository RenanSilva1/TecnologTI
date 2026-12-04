<?php
require 'verifica_sessao.php';
require 'conexao.php';

$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);

$stmt = $conn->prepare('SELECT id, nome, email, telefone FROM clientes WHERE id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$cliente = $stmt->get_result()->fetch_assoc();

if (!$cliente) {
    header('Location: index.php?msg=' . urlencode('Cliente não encontrado.'));
    exit;
}

$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $telefone = trim($_POST['telefone'] ?? '');

    if ($nome === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erro = 'Informe um nome e um e-mail válido.';
        $cliente = ['id' => $id, 'nome' => $nome, 'email' => $email, 'telefone' => $telefone];
    } else {
        $stmt = $conn->prepare('UPDATE clientes SET nome = ?, email = ?, telefone = ? WHERE id = ?');
        $stmt->bind_param('sssi', $nome, $email, $telefone, $id);
        $stmt->execute();
        header('Location: index.php?msg=' . urlencode('Cliente atualizado com sucesso!'));
        exit;
    }
}

$titulo = 'Alterar cliente';
include 'includes/cabecalho.php';
?>
<div class="card">
  <h2>Alterar cliente</h2>
  <?php if ($erro): ?><p class="alerta erro"><?= htmlspecialchars($erro) ?></p><?php endif; ?>
  <form method="POST">
    <input type="hidden" name="id" value="<?= $cliente['id'] ?>">
    <label>Nome</label>
    <input type="text" name="nome" maxlength="100" required value="<?= htmlspecialchars($cliente['nome']) ?>">
    <label>E-mail</label>
    <input type="email" name="email" maxlength="100" required value="<?= htmlspecialchars($cliente['email']) ?>">
    <label>Telefone</label>
    <input type="text" name="telefone" maxlength="20" value="<?= htmlspecialchars($cliente['telefone'] ?? '') ?>">
    <div class="linha">
      <button type="submit" class="btn">Atualizar</button>
      <a class="btn btn-sec" href="index.php">Voltar</a>
    </div>
  </form>
</div>
<?php include 'includes/rodape.php'; ?>
