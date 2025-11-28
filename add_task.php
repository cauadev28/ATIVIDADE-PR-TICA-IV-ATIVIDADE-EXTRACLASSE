<?php
// página pra adicionar nova tarefa
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/functions.php';

check_auth();
$uid = $_SESSION['user_id'];

// se o formulário foi enviado
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = trim($_POST['titulo'] ?? ''); // remove espaços em branco
    $descricao = trim($_POST['descricao'] ?? '');
    $token = $_POST['csrf_token'] ?? '';

    // validações
    // aprendi sobre CSRF então coloquei essa proteção
    if (!csrf_verify($token)) {
        $error = "Token inválido.";
    } elseif (!$titulo) {
        $error = "Título é obrigatório."; // título sempre tem que ter
    } else {
        // tudo ok, salva no banco
        // uso prepared statement pra evitar SQL injection
        $stmt = $pdo->prepare("INSERT INTO tarefas (usuario_id, titulo, descricao) VALUES (?, ?, ?)");
        $stmt->execute([$uid, $titulo, $descricao]);
        flash_set('success', 'Tarefa criada.');
        header('Location: index.php');
        exit; // importante sair aqui senão continua
    }
}

include __DIR__ . '/header.php';
?>
<div class="fade-in">
  <div class="row justify-content-center">
    <div class="col-md-8">
      <div class="card-modern slide-up">
        <div class="card-header-modern">
          <i class="bi bi-plus-circle me-2"></i>Nova Tarefa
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
              <input class="form-control" name="titulo" required placeholder="Ex: Reunião com equipe" autofocus>
            </div>
            
            <div class="mb-4">
              <label class="form-label">
                <i class="bi bi-file-text me-1"></i>Descrição
              </label>
              <textarea class="form-control" name="descricao" rows="5" placeholder="Adicione detalhes sobre esta tarefa..." maxlength="500"></textarea>
              <small class="form-text text-muted">
                <i class="bi bi-info-circle me-1"></i>
                Descreva os detalhes e informações importantes sobre esta tarefa
              </small>
            </div>
            
            <div class="d-flex gap-2 justify-content-end">
              <a class="btn btn-secondary" href="index.php">
                <i class="bi bi-x-circle me-1"></i>Cancelar
              </a>
              <button type="submit" class="btn btn-success">
                <i class="bi bi-check-lg me-1"></i>Salvar Tarefa
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
<?php include __DIR__ . '/footer.php'; ?>
