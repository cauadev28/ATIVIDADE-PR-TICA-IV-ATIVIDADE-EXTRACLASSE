<?php
// marca uma tarefa como concluída
// arquivo simples, só atualiza o campo concluida
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/functions.php';

check_auth();
$uid = $_SESSION['user_id'];

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$token = $_GET['_token'] ?? '';

// valida id e token
// importante validar pra não deixar qualquer um marcar tarefa de outro
if (!$id || !csrf_verify($token)) { 
    header('Location: index.php'); 
    exit; 
}

// atualiza a tarefa pra concluída
// só mudo o campo concluida de 0 pra 1
$stmt = $pdo->prepare("UPDATE tarefas SET concluida = 1 WHERE id = ? AND usuario_id = ?");
$stmt->execute([$id, $uid]);
flash_set('success', 'Tarefa marcada como concluída.');
header('Location: index.php');
exit;
