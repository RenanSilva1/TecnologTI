<?php
require 'verifica_sessao.php';
require 'conexao.php';

$clientes = $conn->query('SELECT id, nome, email, telefone FROM clientes ORDER BY nome');

$titulo = 'Clientes';
include 'includes/cabecalho.php';
?>
<div class="card">
  <div class="linha">
    <h2>Clientes cadastrados</h2>
    <a class="btn" href="incluir.php">+ Novo cliente</a>
  </div>

  <?php if (isset($_GET['msg'])): ?>
    <p class="alerta ok"><?= htmlspecialchars($_GET['msg']) ?></p>
  <?php endif; ?>

  <table>
    <thead>
      <tr><th>ID</th><th>Nome</th><th>E-mail</th><th>Telefone</th><th>Ações</th></tr>
    </thead>
    <tbody>
    <?php if ($clientes->num_rows === 0): ?>
      <tr><td colspan="5">Nenhum cliente cadastrado.</td></tr>
    <?php endif; ?>
    <?php while ($c = $clientes->fetch_assoc()): ?>
      <tr>
        <td><?= $c['id'] ?></td>
        <td><?= htmlspecialchars($c['nome']) ?></td>
        <td><?= htmlspecialchars($c['email']) ?></td>
        <td><?= htmlspecialchars($c['telefone'] ?? '') ?></td>
        <td class="acoes">
          <a class="btn btn-sec" href="alterar.php?id=<?= $c['id'] ?>">Editar</a>
          <form method="POST" action="excluir.php" onsubmit="return confirm('Excluir este cliente?');">
            <input type="hidden" name="id" value="<?= $c['id'] ?>">
            <button type="submit" class="btn btn-perigo">Excluir</button>
          </form>
        </td>
      </tr>
    <?php endwhile; ?>
    </tbody>
  </table>
</div>
<?php include 'includes/rodape.php'; ?>
