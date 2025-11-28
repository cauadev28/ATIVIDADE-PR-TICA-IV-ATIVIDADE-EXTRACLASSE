// ============================================
// TO-DO APP - JAVASCRIPT
// ============================================

// ============================================
// DARK MODE TOGGLE
// ============================================

// função pra alternar entre tema claro e escuro
// salva a preferência no localStorage
// aprendi isso vendo uns tutoriais no youtube
(function() {
  // pega o tema salvo ou usa light como padrão
  const savedTheme = localStorage.getItem('theme') || 'light';
  document.documentElement.setAttribute('data-theme', savedTheme);
  
  // função global pra poder chamar do HTML
  // não sei se é a melhor forma mas funcionou kkk
  window.toggleTheme = function() {
    const currentTheme = document.documentElement.getAttribute('data-theme');
    const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
    document.documentElement.setAttribute('data-theme', newTheme);
    localStorage.setItem('theme', newTheme); // salva a preferência
    
    // atualiza o ícone do botão
    const icon = document.querySelector('.theme-toggle i');
    if (icon) {
      icon.className = newTheme === 'dark' ? 'bi bi-sun' : 'bi bi-moon';
    }
    // console.log('tema mudou pra:', newTheme); // deixei comentado pra debug
  };
  
  // quando a página carrega, ajusta o ícone
  document.addEventListener('DOMContentLoaded', function() {
    const icon = document.querySelector('.theme-toggle i');
    if (icon) {
      const currentTheme = document.documentElement.getAttribute('data-theme');
      icon.className = currentTheme === 'dark' ? 'bi bi-sun' : 'bi bi-moon';
    }
  });
})();

// ============================================
// TOAST NOTIFICATIONS
// ============================================

// sistema de notificações toast
// vi isso em vários sites e quis implementar também
// não sei se tá 100% certo mas funcionou então deixei assim
class Toast {
  static show(message, type = 'info', duration = 3000) {
    const toast = document.createElement('div');
    toast.className = `toast ${type}`;
    
    // ícones diferentes pra cada tipo
    // usei bootstrap icons porque já tava usando no projeto
    const icons = {
      success: 'bi-check-circle-fill',
      error: 'bi-x-circle-fill',
      info: 'bi-info-circle-fill',
      warning: 'bi-exclamation-triangle-fill'
    };
    
    toast.innerHTML = `
      <i class="bi ${icons[type] || icons.info}" style="font-size: 1.5rem;"></i>
      <span>${message}</span>
      <button class="btn-close" onclick="this.parentElement.remove()" style="margin-left: auto;"></button>
    `;
    
    // cria o container se não existir ainda
    let container = document.querySelector('.toast-container');
    if (!container) {
      container = document.createElement('div');
      container.className = 'toast-container';
      document.body.appendChild(container);
    }
    
    container.appendChild(toast);
    
    // remove automaticamente depois de um tempo
    // usei setTimeout aninhado, não sei se é a melhor forma mas funcionou
    setTimeout(() => {
      toast.style.animation = 'slideInRight 0.3s ease-out reverse';
      setTimeout(() => toast.remove(), 300);
    }, duration);
  }
  
  static success(message) {
    this.show(message, 'success');
  }
  
  static error(message) {
    this.show(message, 'error');
  }
  
  static info(message) {
    this.show(message, 'info');
  }
  
  static warning(message) {
    this.show(message, 'warning');
  }
}

// Expor globalmente
window.Toast = Toast;

// ============================================
// DETECTAR MENSAGENS FLASH DO PHP
// ============================================

// converte as mensagens flash do PHP em toasts
// assim fica mais bonito visualmente
// adicionei isso depois porque os alerts do bootstrap eram feios
document.addEventListener('DOMContentLoaded', function() {
  // procura mensagens de sucesso, erro e info
  const successMsg = document.querySelector('.alert-success');
  const errorMsg = document.querySelector('.alert-danger');
  const infoMsg = document.querySelector('.alert-info');
  
  if (successMsg) {
    Toast.success(successMsg.textContent.trim());
    successMsg.style.display = 'none'; // esconde o alert original
  }
  
  if (errorMsg) {
    Toast.error(errorMsg.textContent.trim());
    errorMsg.style.display = 'none';
  }
  
  if (infoMsg) {
    Toast.info(infoMsg.textContent.trim());
    infoMsg.style.display = 'none';
  }
  // console.log('mensagens flash processadas'); // debug
});

// ============================================
// ANIMAÇÕES DE ENTRADA
// ============================================

// animações de entrada dos cards
// adicionei isso pra ficar mais bonito, vi num site e quis fazer igual
document.addEventListener('DOMContentLoaded', function() {
  const cards = document.querySelectorAll('.card-modern, .stats-card, .task-card');
  cards.forEach((card, index) => {
    card.style.opacity = '0';
    card.style.transform = 'translateY(20px)';
    
    // delay diferente pra cada card pra criar efeito cascata
    // não sei se é a melhor forma mas ficou legal
    setTimeout(() => {
      card.style.transition = 'all 0.5s ease-out';
      card.style.opacity = '1';
      card.style.transform = 'translateY(0)';
    }, index * 100);
  });
});

// ============================================
// CONFIRMAÇÃO DE EXCLUSÃO MELHORADA
// ============================================

// melhorei a confirmação de exclusão
// antes só tinha o confirm do HTML, agora é mais bonito
document.addEventListener('DOMContentLoaded', function() {
  const deleteLinks = document.querySelectorAll('a[href*="delete_task"]');
  
  deleteLinks.forEach(link => {
    link.addEventListener('click', function(e) {
      e.preventDefault(); // previne o comportamento padrão
      const href = this.getAttribute('href');
      
      // confirma antes de deletar
      // ainda uso confirm() porque é simples, mas funciona
      if (confirm('Tem certeza que deseja remover esta tarefa? Esta ação não pode ser desfeita.')) {
        window.location.href = href;
      }
    });
  });
});

// ============================================
// BUSCA EM TEMPO REAL (OPCIONAL)
// ============================================

// adicionei feedback visual na busca
// não é busca em tempo real de verdade mas dá um feedback
document.addEventListener('DOMContentLoaded', function() {
  const searchInput = document.querySelector('input[name="q"]');
  if (searchInput) {
    let searchTimeout; // não uso mas deixei aqui caso queira implementar depois
    
    searchInput.addEventListener('input', function() {
      clearTimeout(searchTimeout);
      const query = this.value.trim();
      
      // muda a cor da borda quando tem mais de 2 caracteres
      // pequeno detalhe mas fica mais legal
      if (query.length > 2) {
        this.style.borderColor = 'var(--primary-color)';
      } else {
        this.style.borderColor = '';
      }
    });
  }
});

// ============================================
// FORMULÁRIOS COM VALIDAÇÃO VISUAL
// ============================================

// validação visual nos formulários
// muda a cor da borda quando o campo tá certo ou errado
// adicionei isso porque a validação padrão do HTML é feia
document.addEventListener('DOMContentLoaded', function() {
  const forms = document.querySelectorAll('form');
  
  forms.forEach(form => {
    const inputs = form.querySelectorAll('input[required], textarea[required]');
    
    inputs.forEach(input => {
      // quando sai do campo (blur)
      input.addEventListener('blur', function() {
        if (this.value.trim() === '') {
          this.style.borderColor = 'var(--danger-color)'; // vermelho se vazio
        } else {
          this.style.borderColor = 'var(--success-color)'; // verde se preenchido
        }
      });
      
      // enquanto digita
      input.addEventListener('input', function() {
        if (this.value.trim() !== '') {
          this.style.borderColor = 'var(--success-color)'; // fica verde
        }
      });
    });
    
    // valida antes de enviar
    form.addEventListener('submit', function(e) {
      let isValid = true;
      inputs.forEach(input => {
        if (input.value.trim() === '') {
          input.style.borderColor = 'var(--danger-color)';
          isValid = false;
        }
      });
      
      if (!isValid) {
        e.preventDefault(); // não envia se tiver campo vazio
        Toast.error('Por favor, preencha todos os campos obrigatórios.');
      }
    });
  });
});

// ============================================
// CONTADOR DE CARACTERES (OPCIONAL)
// ============================================

// contador de caracteres nos textareas
// adicionei porque é útil saber quantos caracteres já digitou
document.addEventListener('DOMContentLoaded', function() {
  const textareas = document.querySelectorAll('textarea');
  
  textareas.forEach(textarea => {
    const maxLength = textarea.getAttribute('maxlength') || 500;
    // cria um elemento pra mostrar o contador
    const counter = document.createElement('small');
    counter.className = 'text-muted';
    counter.style.display = 'block';
    counter.style.textAlign = 'right';
    counter.style.marginTop = '0.5rem';
    counter.textContent = `0 / ${maxLength} caracteres`;
    
    textarea.parentElement.appendChild(counter);
    
    // atualiza o contador enquanto digita
    textarea.addEventListener('input', function() {
      const length = this.value.length;
      counter.textContent = `${length} / ${maxLength} caracteres`;
      
      // muda a cor conforme se aproxima do limite
      if (length > maxLength * 0.9) {
        counter.style.color = 'var(--warning-color)'; // amarelo
      } else if (length > maxLength) {
        counter.style.color = 'var(--danger-color)'; // vermelho
      } else {
        counter.style.color = 'var(--text-secondary)'; // cinza normal
      }
    });
  });
});

// ============================================
// SMOOTH SCROLL
// ============================================

document.querySelectorAll('a[href^="#"]').forEach(anchor => {
  anchor.addEventListener('click', function(e) {
    e.preventDefault();
    const target = document.querySelector(this.getAttribute('href'));
    if (target) {
      target.scrollIntoView({
        behavior: 'smooth',
        block: 'start'
      });
    }
  });
});

// ============================================
// LOADING STATES
// ============================================

window.showLoading = function(button) {
  const originalText = button.innerHTML;
  button.disabled = true;
  button.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Carregando...';
  return originalText;
};

window.hideLoading = function(button, originalText) {
  button.disabled = false;
  button.innerHTML = originalText;
};

// Aplicar loading em formulários
document.addEventListener('DOMContentLoaded', function() {
  const forms = document.querySelectorAll('form');
  forms.forEach(form => {
    form.addEventListener('submit', function() {
      const submitBtn = form.querySelector('button[type="submit"]');
      if (submitBtn) {
        showLoading(submitBtn);
      }
    });
  });
});

// ============================================
// COPY TO CLIPBOARD (OPCIONAL)
// ============================================

window.copyToClipboard = function(text) {
  navigator.clipboard.writeText(text).then(() => {
    Toast.success('Copiado para a área de transferência!');
  }).catch(() => {
    Toast.error('Erro ao copiar.');
  });
};
