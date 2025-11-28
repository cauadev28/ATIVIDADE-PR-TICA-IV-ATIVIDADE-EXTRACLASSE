<?php
// página pra editar uma tarefa existente
// basicamente igual a add_task mas com UPDATE ao invés de INSERT
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/functions.php';

check_auth();
$uid = $_SESSION['user_id'];

// pega o id da tarefa pela URL
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
// usei filter_input porque é mais seguro que $_GET direto

// se não tiver id válido, volta pro index
if (!$id) { 
    header('Location: index.php'); 
    exit; 
}

// busca a tarefa no banco
// verifico o usuario_id também pra garantir que é do usuário logado
$stmt = $pdo->prepare("SELECT * FROM tarefas WHERE id = ? AND usuario_id = ?");
$stmt->execute([$id, $uid]);
$task = $stmt->fetch();

// se não encontrar ou não for do usuário, volta
if (!$task) { 
    flash_set('error','Tarefa não encontrada.'); 
    header('Location: index.php'); 
    exit; 
}

// se o formulário foi enviado
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = trim($_POST['titulo'] ?? '');
    $descricao = trim($_POST['descricao'] ?? '');
    $token = $_POST['csrf_token'] ?? '';

    // validações
    if (!csrf_verify($token)) {
        $error = "Token inválido.";
    } elseif (!$titulo) {
        $error = "Título é obrigatório.";
    } else {
        // atualiza no banco
        $stmt = $pdo->prepare("UPDATE tarefas SET titulo = ?, descricao = ? WHERE id = ? AND usuario_id = ?");
        $stmt->execute([$titulo, $descricao, $id, $uid]);
        flash_set('success', 'Tarefa atualizada.');
        header('Location: index.php');
        exit;
    }
}

include __DIR__ . '/header.php';
?>
<div class="fade-in">
  <div class="row justify-content-center">
    <div class="col-md-8">
      <div class="card-modern slide-up">
        <div class="card-header-modern">
          <i class="bi bi-pencil me-2"></i>Editar Tarefa
        </div>
        <div class="card-body-modern">
          <?php if (!empty($error)): ?>
            <div class="alert alert-danger">
              <i class="bi bi-exclamation-triangle me-2"></i><?= e($error) ?>
            </div>
          <?php endif; ?>
          
          <form method="post">
            <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
            
            <div class="mb-4">
              <label class="form-label">
                <i class="bi bi-card-heading me-1"></i>Título da Tarefa
                <span class="text-danger">*</span>
              </label>
              <input class="form-control" name="titulo" value="<?= e($task['titulo']) ?>" required placeholder="Ex: Reunião com equipe" autofocus>
            </div>
            
            <div class="mb-4">
              <label class="form-label">
                <i class="bi bi-file-text me-1"></i>Descrição
              </label>
              <textarea class="form-control" name="descricao" rows="5" placeholder="Adicione detalhes sobre esta tarefa..." maxlength="500"><?= e($task['descricao']) ?></textarea>
              <small class="form-text text-muted">
                <i class="bi bi-info-circle me-1"></i>
                Descreva os detalhes e informações importantes sobre esta tarefa
              </small>
            </div>
            
            <div class="mb-3 p-3 rounded" style="background: var(--bg-tertiary);">
              <small class="text-muted">
                <i class="bi bi-info-circle me-1"></i>
                <strong>Status:</strong> 
                <?php if ($task['concluida']): ?>
                  <span class="badge" style="background: var(--success-color);">Concluída</span>
                <?php else: ?>
                  <span class="badge" style="background: var(--warning-color);">Pendente</span>
                <?php endif; ?>
                | 
                <strong>Criada em:</strong> <?= date('d/m/Y H:i', strtotime($task['data_criacao'])) ?>
              </small>
            </div>
            
            <div class="d-flex gap-2 justify-content-end">
              <a class="btn btn-secondary" href="index.php">
                <i class="bi bi-x-circle me-1"></i>Cancelar
              </a>
              <button type="submit" class="btn btn-primary">
                <i class="bi bi-check-lg me-1"></i>Salvar Alterações
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
<?php include __DIR__ . '/footer.php'; ?>
