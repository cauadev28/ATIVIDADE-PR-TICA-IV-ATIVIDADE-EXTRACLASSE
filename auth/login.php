<?php
// página de login
// essa parte foi meio complicada de fazer funcionar direito
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../functions.php';

// se o formulário foi enviado
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = filter_var($_POST['email'], FILTER_VALIDATE_EMAIL);
    $senha = $_POST['senha'] ?? '';
    $token = $_POST['csrf_token'] ?? '';

    if (!csrf_verify($token)) {
        $error = "Token inválido.";
    } else {
        // busca o usuário no banco
        // pego id, nome e senha porque preciso verificar a senha depois
        $stmt = $pdo->prepare("SELECT id, nome, senha FROM usuarios WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        
        // verifica se encontrou e se a senha está correta
        // password_verify compara a senha com o hash salvo
        // não entendi muito bem como funciona mas funcionou kkk
        if ($user && password_verify($senha, $user['senha'])) {
            // login ok, salva na sessão
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['nome'];
            header('Location: ../index.php');
            exit;
        } else {
            // não mostra qual está errado (email ou senha) por segurança
            // vi isso num tutorial
            $error = "Email ou senha incorretos.";
        }
    }
}

include __DIR__ . '/../header.php';
?>
<div class="fade-in">
  <div class="row justify-content-center">
    <div class="col-md-5">
      <div class="card-modern slide-up">
        <div class="card-header-modern text-center">
          <i class="bi bi-box-arrow-in-right me-2"></i>Login
        </div>
        <div class="card-body-modern">
          <?php if ($msg = flash_get('success')): ?>
            <div class="alert alert-success">
              <i class="bi bi-check-circle me-2"></i><?= e($msg) ?>
            </div>
          <?php endif; ?>
          <?php if (!empty($error)): ?>
            <div class="alert alert-danger">
              <i class="bi bi-exclamation-triangle me-2"></i><?= e($error) ?>
            </div>
          <?php endif; ?>
          
          <form method="post">
            <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
            
            <div class="mb-4">
              <label class="form-label">
                <i class="bi bi-envelope me-1"></i>Email
              </label>
              <input class="form-control" name="email" type="email" required placeholder="seu@email.com">
            </div>
            
            <div class="mb-4">
              <label class="form-label">
                <i class="bi bi-lock me-1"></i>Senha
              </label>
              <input class="form-control" name="senha" type="password" required placeholder="Digite sua senha">
            </div>
            
            <div class="d-grid gap-2">
              <button type="submit" class="btn btn-primary btn-lg">
                <i class="bi bi-box-arrow-in-right me-2"></i>Entrar
              </button>
            </div>
            
            <div class="text-center mt-3">
              <p class="text-muted mb-0">
                Não tem uma conta? 
                <a href="register.php" class="text-decoration-none">
                  <strong>Registre-se aqui</strong>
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
