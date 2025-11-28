<?php
// faz logout do usuário
// tive que pesquisar bastante pra fazer isso funcionar direito
require_once __DIR__ . '/../config.php'; // precisa iniciar a sessão primeiro

// limpa todas as variáveis da sessão
$_SESSION = array();

// se estiver usando cookies de sessão, remove o cookie também
// vi isso num tutorial porque antes não tava funcionando direito
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// destrói a sessão
session_destroy();

// redireciona pro login
header('Location: login.php');
exit;
