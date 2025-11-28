<?php
// Configurações do banco de dados
// usando xampp então localhost padrão

define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'todo_app');
define('DB_USER', 'root');
define('DB_PASS', ''); // sem senha no xampp

// inicia sessão em todas as páginas
// precisa chamar isso antes de usar $_SESSION
session_start();
