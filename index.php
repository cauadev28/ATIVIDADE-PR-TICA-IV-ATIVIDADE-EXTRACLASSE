<?php
// página principal - dashboard
// ainda tô aprendendo então pode ter coisa melhorável aqui kkk
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/functions.php';

check_auth(); // verifica se está logado
$uid = $_SESSION['user_id']; // pega id do usuário logado

// busca quantas tarefas pendentes tem
// tentei fazer diferente mas essa query funcionou melhor
$stmt = $pdo->prepare("SELECT COUNT(*) AS total_pendentes FROM tarefas WHERE usuario_id = ? AND concluida = 0");
$stmt->execute([$uid]); 
$pendentes = (int)$stmt->fetchColumn(); // converte pra int pra garantir

// busca quantas tarefas concluídas tem
$stmt = $pdo->prepare("SELECT COUNT(*) AS total_concluidas FROM tarefas WHERE usuario_id = ? AND concluida = 1");
$stmt->execute([$uid]); 
$concluidas = (int)$stmt->fetchColumn();

// lista as tarefas pendentes pra mostrar embaixo
// ordena por data de criação (mais antigas primeiro)
// TODO: talvez adicionar paginação depois se tiver muitas tarefas
$stmt = $pdo->prepare("SELECT id, titulo, descricao, data_criacao FROM tarefas WHERE usuario_id = ? AND concluida = 0 ORDER BY data_criacao ASC");
$stmt->execute([$uid]); 
$lista_pendentes = $stmt->fetchAll();

include __DIR__ . '/header.php';
$total = $pendentes + $concluidas;
$percentual = $total > 0 ? round(($concluidas / $total) * 100) : 0;
?>
<div class="fade-in">
  <!-- Cards de Estatísticas -->
  <div class="row mb-4">
    <div class="col-md-3 mb-3">
      <div class="stats-card slide-up">
        <div class="d-flex align-items-center justify-content-between">
          <div>
            <div class="stats-number"><?= $total ?></div>
            <div class="stats-label">Total de Tarefas</div>
          </div>
          <i class="bi bi-list-check" style="font-size: 2.5rem; opacity: 0.3;"></i>
        </div>
      </div>
    </div>
    <div class="col-md-3 mb-3">
      <div class="stats-card slide-up">
        <div class="d-flex align-items-center justify-content-between">
          <div>
            <div class="stats-number" style="color: var(--warning-color);"><?= $pendentes ?></div>
            <div class="stats-label">Pendentes</div>
          </div>
          <i class="bi bi-clock-history" style="font-size: 2.5rem; opacity: 0.3; color: var(--warning-color);"></i>
        </div>
      </div>
    </div>
    <div class="col-md-3 mb-3">
      <div class="stats-card slide-up">
        <div class="d-flex align-items-center justify-content-between">
          <div>
            <div class="stats-number" style="color: var(--success-color);"><?= $concluidas ?></div>
            <div class="stats-label">Concluídas</div>
          </div>
          <i class="bi bi-check-circle" style="font-size: 2.5rem; opacity: 0.3; color: var(--success-color);"></i>
        </div>
      </div>
    </div>
    <div class="col-md-3 mb-3">
      <div class="stats-card slide-up">
        <div class="d-flex align-items-center justify-content-between">
          <div>
            <div class="stats-number" style="color: var(--primary-color);"><?= $percentual ?>%</div>
            <div class="stats-label">Progresso</div>
          </div>
          <i class="bi bi-graph-up-arrow" style="font-size: 2.5rem; opacity: 0.3; color: var(--primary-color);"></i>
        </div>
      </div>
    </div>
  </div>

  <div class="row">
    <!-- Gráfico de Progresso -->
    <div class="col-md-6 mb-4">
      <div class="card-modern slide-up">
        <div class="card-header-modern">
          <i class="bi bi-pie-chart me-2"></i>Progresso Geral
        </div>
        <div class="card-body-modern">
          <canvas id="statusChart" style="max-height: 300px;"></canvas>
          <div class="mt-3 text-center">
            <div class="progress" style="height: 25px; border-radius: var(--radius-md);">
              <div class="progress-bar" role="progressbar" style="width: <?= $percentual ?>%; background: linear-gradient(135deg, var(--success-color) 0%, #059669 100%);" aria-valuenow="<?= $percentual ?>" aria-valuemin="0" aria-valuemax="100">
                <strong><?= $percentual ?>% Concluído</strong>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Próximas Tarefas -->
    <div class="col-md-6 mb-4">
      <div class="card-modern slide-up">
        <div class="card-header-modern">
          <i class="bi bi-list-ul me-2"></i>Próximas Tarefas Pendentes
        </div>
        <div class="card-body-modern">
          <?php if (empty($lista_pendentes)): ?>
            <div class="empty-state">
              <div class="empty-state-icon">
                <i class="bi bi-check2-all"></i>
              </div>
              <h5>Parabéns! 🎉</h5>
              <p>Você não tem tarefas pendentes no momento.</p>
              <a class="btn btn-primary" href="add_task.php">
                <i class="bi bi-plus-circle me-1"></i>Criar Nova Tarefa
              </a>
            </div>
          <?php else: ?>
            <div class="task-list">
              <?php foreach ($lista_pendentes as $index => $t): ?>
                <div class="task-card slide-up" style="animation-delay: <?= $index * 0.1 ?>s;">
                  <div class="task-title">
                    <i class="bi bi-circle me-2" style="font-size: 0.8rem;"></i><?= e($t['titulo']) ?>
                  </div>
                  <?php if (!empty($t['descricao'])): ?>
                    <div class="task-description"><?= e($t['descricao']) ?></div>
                  <?php endif; ?>
                  <div class="task-meta">
                    <i class="bi bi-calendar3 me-1"></i>
                    <span><?= date('d/m/Y H:i', strtotime($t['data_criacao'])) ?></span>
                  </div>
                  <div class="task-actions">
                    <a class="btn btn-sm btn-success" href="toggle_complete.php?id=<?= $t['id'] ?>&_token=<?= csrf_token() ?>">
                      <i class="bi bi-check-lg me-1"></i>Concluir
                    </a>
                    <a class="btn btn-sm btn-primary" href="edit_task.php?id=<?= $t['id'] ?>">
                      <i class="bi bi-pencil me-1"></i>Editar
                    </a>
                    <a class="btn btn-sm btn-danger" href="delete_task.php?id=<?= $t['id'] ?>&_token=<?= csrf_token() ?>">
                      <i class="bi bi-trash me-1"></i>Remover
                    </a>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>
            <div class="mt-3 text-center">
              <a class="btn btn-primary" href="add_task.php">
                <i class="bi bi-plus-circle me-1"></i>Nova Tarefa
              </a>
              <a class="btn btn-secondary" href="tasks.php">
                <i class="bi bi-list-task me-1"></i>Ver Todas
              </a>
            </div>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
  document.addEventListener('DOMContentLoaded', () => {
    const pendentes = <?= json_encode($pendentes) ?>;
    const concluidas = <?= json_encode($concluidas) ?>;
    const ctx = document.getElementById('statusChart');
    
    if (ctx) {
      new Chart(ctx, {
        type: 'doughnut',
        data: {
          labels: ['Pendentes', 'Concluídas'],
          datasets: [{
            data: [pendentes, concluidas],
            backgroundColor: [
              'rgba(245, 158, 11, 0.8)',
              'rgba(16, 185, 129, 0.8)'
            ],
            borderColor: [
              'rgba(245, 158, 11, 1)',
              'rgba(16, 185, 129, 1)'
            ],
            borderWidth: 2,
            hoverOffset: 4
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: true,
          plugins: {
            legend: {
              position: 'bottom',
              labels: {
                padding: 15,
                font: {
                  size: 14,
                  weight: '500'
                }
              }
            },
            tooltip: {
              backgroundColor: 'rgba(0, 0, 0, 0.8)',
              padding: 12,
              titleFont: {
                size: 14
              },
              bodyFont: {
                size: 13
              }
            }
          },
          animation: {
            animateRotate: true,
            duration: 2000
          }
        }
      });
    }
  });
</script>

<?php include __DIR__ . '/footer.php'; ?>
