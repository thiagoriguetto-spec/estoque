<?php

// Carregado no início de todas as páginas
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/conexao.php';
require_once __DIR__ .'/funcoes.php';


session_start([
    'cookie_httponly' => true,
    'cookie_samesite' => 'lax',
    'use_strict_mode' => true,
]);
$pdo = conectar ();