<?php

$servidor = "localhost";
$usuario = "root";
$senha = "123456";
$banco = "unibem0_db";

$conexao = mysqli_connect(
    $servidor,
    $usuario,
    $senha,
    $banco
);

if (!$conexao) {
    die("Erro: não foi possível conectar ao MySQL. " . mysqli_connect_error());
}

?>