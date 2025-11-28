<?php
// página de registro de novo usuário
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $email = filter_var($_POST['email'], FILTER_VALIDATE_EMAIL);
    $senha = $_POST['senha'] ?? '';
    $token = $_POST['csrf_token'] ?? '';

    // validações
    // coloquei várias validações porque antes tava dando erro
    if (!csrf_verify($token)) {
        $error = "Token inválido.";
    } elseif (!$nome || !$email || strlen($senha) < 6) {
        $error = "Preencha corretamente os campos. Senha deve ter 6+ caracteres.";
        // coloquei mínimo de 6 porque menos que isso é muito fraco
    } else {
        // verifica se o email já existe
        // importante verificar antes de tentar inserir
        $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $error = "Email já cadastrado.";
        } else {
            // cria hash da senha e salva no banco
            // nunca salvar senha em texto puro!
            $hash = password_hash($senha, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO usuarios (nome, email, senha) VALUES (?, ?, ?)");
            $stmt->execute([$nome, $email, $hash]);
            flash_set('success', 'Usuário criado. Faça login.');
            header('Location: login.php');
            exit;
        }
    }
}
include __DIR__ . '/../header.php';
?>
<div class="fade-in">
  <div class="row justify-content-center">
    <div class="col-md-6">
      <div class="card-modern slide-up">
        <div class="card-header-modern text-center">
          <i class="bi bi-person-plus me-2"></i>Criar Conta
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
                <i class="bi bi-person me-1"></i>Nome Completo
              </label>
              <input class="form-control" name="nome" required placeholder="Seu nome completo">
            </div>
            
            <div class="mb-4">
              <label class="form-label">
                <i class="bi bi-envelope me-1"></i>Email
              </label>
              <input class="form-control" name="email" type="email" required placeholder="seu@email.com">
            </div>
            
            <div class="mb-4">
              <label class="form-label">
                <i class="bi bi-lock me-1"></i>Senha
                <small class="text-muted">(mínimo 6 caracteres)</small>
              </label>
              <input class="form-control" name="senha" type="password" required placeholder="Digite uma senha segura" minlength="6">
              <small class="form-text text-muted">
                <i class="bi bi-info-circle me-1"></i>
                Use pelo menos 6 caracteres para sua senha
              </small>
            </div>
            
            <div class="d-grid gap-2">
              <button type="submit" class="btn btn-primary btn-lg">
                <i class="bi bi-person-plus me-2"></i>Criar Conta
              </button>
            </div>
            
            <div class="text-center mt-3">
              <p class="text-muted mb-0">
                Já tem uma conta? 
                <a href="login.php" class="text-decoration-none">
                  <strong>Faça login aqui</strong>
                </a>
              </p>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
<?php include __DIR__ . '/../footer.php'; ?>
