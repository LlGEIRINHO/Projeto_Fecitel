<?php
// set_redirect.php
session_start();

// Recebe 'to' via GET ou POST
$to = $_REQUEST['to'] ?? '';
$same_tab = isset($_REQUEST['same_tab']) && ($_REQUEST['same_tab'] === '1' || $_REQUEST['same_tab'] === 'true');

// validações mínimas
$allowed = [
    'inscricao.php',
    'index.php',
    'meus_eventos.php'
];
// só aceita rotas conhecidas (evita open redirect)
if (!in_array($to, $allowed)) {
    echo 'invalid';
    exit();
}

$_SESSION['redirect_after_login'] = $to;
$_SESSION['open_in_same_tab'] = $same_tab ? 1 : 0;

echo 'ok';
