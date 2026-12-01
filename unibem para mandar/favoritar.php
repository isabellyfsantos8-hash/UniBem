<?php
session_start();
require_once 'conexao.php';

if (!isset($_SESSION['id_usuario'])) { header("Location: login.html"); exit(); }

//Só aceita voltar para páginas internas conhecidas
$voltar = isset($_POST['voltar']) ? $_POST['voltar'] : 'doacoes.php';
if (!preg_match('/^[a-z_]+\.php(\?id=[0-9]+)?$/', $voltar)) { $voltar = 'doacoes.php'; }

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['id_produto'])) {
    $id_usuario = $_SESSION['id_usuario'];
    $id_produto = (int)$_POST['id_produto'];

    //Se já é favorito, remove; senão, adiciona
    $st = mysqli_prepare($conexao, "SELECT id_favorito FROM favoritos WHERE id_usuario = ? AND id_produto = ?");
    mysqli_stmt_bind_param($st, "ii", $id_usuario, $id_produto);
    mysqli_stmt_execute($st);
    mysqli_stmt_store_result($st);
    $existe = mysqli_stmt_num_rows($st) > 0;
    mysqli_stmt_close($st);

    if ($existe) {
        $st = mysqli_prepare($conexao, "DELETE FROM favoritos WHERE id_usuario = ? AND id_produto = ?");
        $_SESSION['flash'] = ['sucesso', 'Item removido dos favoritos.'];
    } else {
        $st = mysqli_prepare($conexao, "INSERT INTO favoritos(id_usuario, id_produto) VALUES(?, ?)");
        $_SESSION['flash'] = ['sucesso', 'Item adicionado aos favoritos!'];
    }
    mysqli_stmt_bind_param($st, "ii", $id_usuario, $id_produto);
    if (!mysqli_stmt_execute($st)) { $_SESSION['flash'] = ['erro', 'Não foi possível atualizar os favoritos.']; }
    mysqli_stmt_close($st);
}
mysqli_close($conexao);
header("Location: " . $voltar);
exit();
