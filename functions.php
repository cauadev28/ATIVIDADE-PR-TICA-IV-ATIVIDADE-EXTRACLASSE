<?php
// funções auxiliares que uso em várias páginas
// coloquei tudo aqui pra não repetir código

// função pra escapar strings e evitar XSS
// aprendi isso depois de ter problemas com segurança
// antes tava dando erro quando tinha caracteres especiais
function e($str) {
    return htmlspecialchars($str, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

// verifica se o usuário está logado
// se não tiver user_id na sessão, redireciona pro login
// coloquei isso em todas as páginas que precisam de login
function check_auth() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: /ATIVIDADE/auth/login.php");
        exit; // importante parar aqui senão continua executando
    }
}

// sistema de mensagens flash (temporárias)
// uso pra mostrar mensagens de sucesso/erro
// vi isso num tutorial e achei útil
function flash_set($key, $msg) {
    $_SESSION['flash'][$key] = $msg;
}

// pega a mensagem flash e já remove da sessão
// assim só mostra uma vez
// se não remover fica aparecendo toda hora
function flash_get($key) {
    if (isset($_SESSION['flash'][$key])) {
        $m = $_SESSION['flash'][$key];
        unset($_SESSION['flash'][$key]); // remove depois de pegar
        return $m;
    }
    return null;
}

// proteção CSRF básica
// vi num tutorial e implementei pra evitar ataques
// não sei se tá 100% seguro mas é melhor que nada
function csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        // gera token aleatório de 32 bytes
        // não entendi muito bem como funciona mas funcionou kkk
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

// verifica se o token é válido
// uso hash_equals porque é mais seguro que ==
function csrf_verify($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}
