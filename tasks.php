<?php
// página que lista todas as tarefas com filtros
// essa parte deu um pouco de trabalho pra fazer funcionar direito
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/functions.php';

check_auth();
$uid = $_SESSION['user_id'];

// pega os parâmetros de busca e filtro
$q = trim($_GET['q'] ?? ''); // busca por texto
$status = isset($_GET['status']) ? ($_GET['status'] === '1' ? 1 : 0) : null; // filtro por status
// essa linha ficou meio confusa mas funcionou então deixei assim

// faz a query dependendo do que foi filtrado
// tentei fazer de outra forma mas ficou muito complicado
if ($q !== '') {
    // busca por descrição usando LIKE
    // não sei se é a melhor forma mas funcionou
    $stmt = $pdo->prepare("SELECT id, titulo, descricao, concluida, data_criacao FROM tarefas WHERE usuario_id = ? AND descricao LIKE CONCAT('%', ?, '%') ORDER BY data_criacao DESC");
    $stmt->execute([$uid, $q]);
    $tarefas = $stmt->fetchAll();
} elseif ($status !== null) {
    // filtra por status (pendente ou concluída)
    $stmt = $pdo->prepare("SELECT id, titulo, descricao, concluida, data_criacao FROM tarefas WHERE usuario_id = ? AND concluida = ? ORDER BY data_criacao DESC");
    $stmt->execute([$uid, $status]);
    $tarefas = $stmt->fetchAll();
} else {
    // lista todas as tarefas sem filtro
    $stmt = $pdo->prepare("SELECT id, titulo, descricao, concluida, data_criacao FROM tarefas WHERE usuario_id = ? ORDER BY data_criacao DESC");
    $stmt->execute([$uid]);
    $tarefas = $stmt->fetchAll();
}

include __DIR__ . '/header.php';
?>
<div class="fade-in">
  <div class="row mb-4">
    <div class="col-md-12">
      <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">
          <i class="bi bi-list-task me-2"></i>Minhas Tarefas
        </h2>
        <a class="btn btn-success" href="add_task.php">
          <i class="bi bi-plus-circle me-1"></i>Nova Tarefa
        </a>
      </div>

      <!-- Filtros e Busca -->
      <div class="card-modern mb-4">
        <div class="card-body-modern">
          <form class="row g-3" method="get">
            <div class="col-md-5">
              <label class="form-label">
                <i class="bi bi-search me-1"></i>Buscar por descrição
              </label>
              <input name="q" value="<?= e($q) ?>" class="form-control" placeholder="Digite para buscar...">
            </div>
            <div class="col-md-4">
              <label class="form-label">
                <i class="bi bi-funnel me-1"></i>Filtrar por status
              </label>
              <select name="status" class="form-select">
                <option value="">Todos</option>
                <option value="0" <?= $status === 0 ? 'selected' : '' ?>>Pendentes</option>
                <option value="1" <?= $status === 1 ? 'selected' : '' ?>>Concluídas</option>
              </select>
            </div>
            <div class="col-md-3 d-flex align-items-end">
              <button type="submit" class="btn btn-primary w-100">
                <i class="bi bi-funnel-fill me-1"></i>Filtrar
              </button>
            </div>
            <?php if ($q || $status !== null): ?>
              <div class="col-12">
                <a href="tasks.php" class="btn btn-sm btn-secondary">
                  <i class="bi bi-x-circle me-1"></i>Limpar Filtros
                </a>
              </div>
            <?php endif; ?>
          </form>
        </div>
      </div>

      <!-- Lista de Tarefas -->
      <?php if (empty($tarefas)): ?>
        <div class="card-modern">
          <div class="card-body-modern">
            <div class="empty-state">
              <div class="empty-state-icon">
                <i class="bi bi-inbox"></i>
              </div>
              <h5>Nenhuma tarefa encontrada</h5>
              <p class="text-muted">
                <?php if ($q || $status !== null): ?>
                  Tente ajustar os filtros de busca.
                <?php else: ?>
                  Comece criando sua primeira tarefa!
                <?php endif; ?>
              </p>
              <a class="btn btn-primary" href="add_task.php">
                <i class="bi bi-plus-circle me-1"></i>Criar Nova Tarefa
              </a>
            </div>
          </div>
        </div>
      <?php else: ?>
        <div class="row">
          <?php foreach ($tarefas as $index => $t): ?>
            <div class="col-md-6 mb-3">
              <div class="task-card slide-up <?= $t['concluida'] ? 'completed' : '' ?>" style="animation-delay: <?= $index * 0.05 ?>s;">
                <div class="d-flex justify-content-between align-items-start mb-2">
                  <div class="task-title flex-grow-1">
                    <?php if ($t['concluida']): ?>
                      <i class="bi bi-check-circle-fill me-2" style="color: var(--success-color);"></i>
                    <?php else: ?>
                      <i class="bi bi-circle me-2"></i>
                    <?php endif; ?>
                    <?= e($t['titulo']) ?>
                  </div>
                  <?php if ($t['concluida']): ?>
                    <span class="badge" style="background: linear-gradient(135deg, var(--success-color) 0%, #059669 100%);">
                      <i class="bi bi-check-lg me-1"></i>Concluída
                    </span>
                  <?php endif; ?>
                </div>
                
                <?php if (!empty($t['descricao'])): ?>
                  <div class="task-description"><?= e($t['descricao']) ?></div>
                <?php endif; ?>
                
                <div class="task-meta">
                  <i class="bi bi-calendar3 me-1"></i>
                  <span><?= date('d/m/Y H:i', strtotime($t['data_criacao'])) ?></span>
                </div>
                
                <div class="task-actions">
                  <?php if (!$t['concluida']): ?>
                    <a class="btn btn-sm btn-success" href="toggle_complete.php?id=<?= $t['id'] ?>&_token=<?= csrf_token() ?>">
                      <i class="bi bi-check-lg me-1"></i>Concluir
                    </a>
                  <?php endif; ?>
                  <a class="btn btn-sm btn-primary" href="edit_task.php?id=<?= $t['id'] ?>">
                    <i class="bi bi-pencil me-1"></i>Editar
                  </a>
                  <a class="btn btn-sm btn-danger" href="delete_task.php?id=<?= $t['id'] ?>&_token=<?= csrf_token() ?>">
                    <i class="bi bi-trash me-1"></i>Remover
                  </a>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
        
        <div class="mt-4 text-center">
          <p class="text-muted">
            <i class="bi bi-info-circle me-1"></i>
            Total de <?= count($tarefas) ?> tarefa(s) encontrada(s)
          </p>
        </div>
      <?php endif; ?>
    </div>
  </div>
</div>

<?php include __DIR__ . '/footer.php'; ?>
