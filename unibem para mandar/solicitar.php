<?php
session_start();
require_once 'conexao.php';

if (!isset($_SESSION['id_usuario'])) { header("Location: login.html"); exit(); }

$id_produto = isset($_POST['id_produto']) ? (int)$_POST['id_produto'] : 0;
$destino = "produto.php?id=" . $id_produto;

if ($_SERVER["REQUEST_METHOD"] == "POST" && $id_produto > 0) {
    $id_usuario = $_SESSION['id_usuario'];
    $mensagem_sol = isset($_POST['mensagem']) && !empty(trim($_POST['mensagem'])) ? trim($_POST['mensagem']) : NULL;

    $st = mysqli_prepare($conexao, "SELECT id_usuario, status_produto FROM produtos WHERE id_produto = ?");
    mysqli_stmt_bind_param($st, "i", $id_produto);
    mysqli_stmt_execute($st);
    $p = mysqli_fetch_assoc(mysqli_stmt_get_result($st));
    mysqli_stmt_close($st);

    if (!$p) {
        $_SESSION['flash'] = ['erro', 'Item não encontrado.']; $destino = "doacoes.php";
    } elseif ($p['status_produto'] !== 'disponivel') {
        $_SESSION['flash'] = ['erro', 'Este item não está mais disponível.'];
    } elseif ((int)$p['id_usuario'] === (int)$id_usuario) {
        $_SESSION['flash'] = ['erro', 'Você não pode solicitar o seu próprio item.'];
    } else {
        $st = mysqli_prepare($conexao, "SELECT id_solicitacao FROM solicitacoes WHERE id_usuario = ? AND id_produto = ? AND status = 'pendente'");
        mysqli_stmt_bind_param($st, "ii", $id_usuario, $id_produto);
        mysqli_stmt_execute($st);
        mysqli_stmt_store_result($st);
        $duplicada = mysqli_stmt_num_rows($st) > 0;
        mysqli_stmt_close($st);

        if ($duplicada) {
            $_SESSION['flash'] = ['erro', 'Você já solicitou este item.'];
        } else {
            $st = mysqli_prepare($conexao, "INSERT INTO solicitacoes(id_usuario, id_produto, mensagem) VALUES(?,?,?)");
            mysqli_stmt_bind_param($st, "iis", $id_usuario, $id_produto, $mensagem_sol);
            if (mysqli_stmt_execute($st)) {
                $_SESSION['flash'] = ['sucesso', 'Solicitação enviada! Acompanhe no seu painel.'];
                $destino = "painel.php";
            } else {
                $_SESSION['flash'] = ['erro', 'Erro ao solicitar: ' . mysqli_stmt_error($st)];
            }
            mysqli_stmt_close($st);
        }
    }
}
mysqli_close($conexao);
header("Location: " . $destino);
exit();
