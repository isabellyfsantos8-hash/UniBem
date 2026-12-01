<?php
// Informa ao front-end (index.html) se há usuário logado
session_start();
header('Content-Type: application/json; charset=utf-8');
echo json_encode([
    'logado' => isset($_SESSION['id_usuario']),
    'nome'   => $_SESSION['nome_usuario'] ?? null
]);
