<?php
// deleta uma tarefa
// cuidado com DELETE, uma vez deletado não tem volta!
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/functions.php';

check_auth();
$uid = $_SESSION['user_id'];

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$token = $_GET['_token'] ?? '';

// valida id e token CSRF
// sempre validar antes de deletar qualquer coisa
if (!$id || !csrf_verify($token)) {
    flash_set('error', 'Requisição inválida.');
    header('Location: index.php'); 
    exit;
}

// remove a tarefa do banco
// verifico usuario_id também pra garantir que só deleta tarefa própria
$stmt = $pdo->prepare("DELETE FROM tarefas WHERE id = ? AND usuario_id = ?");
$stmt->execute([$id, $uid]);
flash_set('success', 'Tarefa removida.');
header('Location: index.php');
exit;
