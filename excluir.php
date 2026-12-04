<?php
require 'verifica_sessao.php';
require 'conexao.php';

// A exclusão só é aceita via POST (evita apagar dados por um simples link).
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    $stmt = $conn->prepare('DELETE FROM clientes WHERE id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    header('Location: index.php?msg=' . urlencode('Cliente excluído com sucesso!'));
    exit;
}

header('Location: index.php');
exit;
