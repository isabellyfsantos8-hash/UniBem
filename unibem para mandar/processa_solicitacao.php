<?php
session_start();
require_once 'conexao.php';

if (!isset($_SESSION['id_usuario'])) { header("Location: login.html"); exit(); }

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['id_solicitacao']) && isset($_POST['acao'])) {
    $id_usuario = $_SESSION['id_usuario'];
    $id_solicitacao = (int)$_POST['id_solicitacao'];
    $acao = $_POST['acao'];

    //Busca a solicitação junto com o dono do item
    $st = mysqli_prepare($conexao, "SELECT s.id_usuario AS solicitante, s.id_produto, s.status, p.id_usuario AS dono FROM solicitacoes s JOIN produtos p ON p.id_produto = s.id_produto WHERE s.id_solicitacao = ?");
    mysqli_stmt_bind_param($st, "i", $id_solicitacao);
    mysqli_stmt_execute($st);
    $s = mysqli_fetch_assoc(mysqli_stmt_get_result($st));
    mysqli_stmt_close($st);

    if (!$s || $s['status'] !== 'pendente') {
        $_SESSION['flash'] = ['erro', 'Solicitação não encontrada ou já respondida.'];
    } elseif ($acao === 'cancelar' && (int)$s['solicitante'] === (int)$id_usuario) {
        $st = mysqli_prepare($conexao, "UPDATE solicitacoes SET status = 'cancelada' WHERE id_solicitacao = ?");
        mysqli_stmt_bind_param($st, "i", $id_solicitacao); mysqli_stmt_execute($st); mysqli_stmt_close($st);
        $_SESSION['flash'] = ['sucesso', 'Solicitação cancelada.'];
    } elseif (($acao === 'aceitar' || $acao === 'recusar') && (int)$s['dono'] === (int)$id_usuario) {
        if ($acao === 'aceitar') {
            //Aceita esta, reserva o item e recusa as demais pendentes
            $st = mysqli_prepare($conexao, "UPDATE solicitacoes SET status = 'aceita' WHERE id_solicitacao = ?");
            mysqli_stmt_bind_param($st, "i", $id_solicitacao); mysqli_stmt_execute($st); mysqli_stmt_close($st);

            $st = mysqli_prepare($conexao, "UPDATE solicitacoes SET status = 'recusada' WHERE id_produto = ? AND status = 'pendente' AND id_solicitacao <> ?");
            mysqli_stmt_bind_param($st, "ii", $s['id_produto'], $id_solicitacao); mysqli_stmt_execute($st); mysqli_stmt_close($st);

            $st = mysqli_prepare($conexao, "UPDATE produtos SET status_produto = 'reservado' WHERE id_produto = ?");
            mysqli_stmt_bind_param($st, "i", $s['id_produto']); mysqli_stmt_execute($st); mysqli_stmt_close($st);
            $_SESSION['flash'] = ['sucesso', 'Solicitação aceita! Os contatos já aparecem no painel.'];
        } else {
            $st = mysqli_prepare($conexao, "UPDATE solicitacoes SET status = 'recusada' WHERE id_solicitacao = ?");
            mysqli_stmt_bind_param($st, "i", $id_solicitacao); mysqli_stmt_execute($st); mysqli_stmt_close($st);
            $_SESSION['flash'] = ['sucesso', 'Solicitação recusada.'];
        }
    } else {
        $_SESSION['flash'] = ['erro', 'Ação não permitida.'];
    }
}
mysqli_close($conexao);
header("Location: painel.php");
exit();
