<?php

$userName = $_SESSION['user_name'] ?? null;
?>
<nav class="navbar navbar-expand-md navbar-dark bg-primary">
  <div class="container">
    <a class="navbar-brand" href="/ATIVIDADE/">
      <i class="bi bi-check2-square me-2"></i>ToDo App
    </a>
    <button class="navbar-toggler d-md-none" type="button" data-bs-toggle="collapse" data-bs-target="#navMain" aria-controls="navMain" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navMain">
      <ul class="navbar-nav ms-auto align-items-center">
        <?php if ($userName): ?>
          <li class="nav-item">
            <a class="nav-link" href="/ATIVIDADE/">
              <i class="bi bi-speedometer2 me-1"></i>Dashboard
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="/ATIVIDADE/tasks.php">
              <i class="bi bi-list-task me-1"></i>Tarefas
            </a>
          </li>
          <li class="nav-item">
            <span class="nav-link">
              <i class="bi bi-person-circle me-1"></i>Olá, <?= e($userName) ?>
            </span>
          </li>
          <li class="nav-item">
            <button class="theme-toggle" onclick="toggleTheme()" title="Alternar tema">
              <i class="bi bi-moon"></i>
            </button>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="/ATIVIDADE/auth/logout.php">
              <i class="bi bi-box-arrow-right me-1"></i>Sair
            </a>
          </li>
        <?php else: ?>
          <li class="nav-item">
            <button class="theme-toggle" onclick="toggleTheme()" title="Alternar tema">
              <i class="bi bi-moon"></i>
            </button>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="/ATIVIDADE/auth/login.php">
              <i class="bi bi-box-arrow-in-right me-1"></i>Login
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="/ATIVIDADE/auth/register.php">
              <i class="bi bi-person-plus me-1"></i>Registrar
            </a>
          </li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>
