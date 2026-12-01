<?php
session_start();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = strip_tags(trim($_POST['Nome'] ?? ''));
    $email = filter_var(trim($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL);
    $mensagem = strip_tags(trim($_POST['Mensagem'] ?? ''));

    $para = 'unibemoficial@gmail.com';
    $assunto = "Suporte UniBem - Mensagem de $nome";
    $corpo = "Nome: $nome\nE-mail: $email\n\nMensagem:\n$mensagem";
    $headers = "From: no-reply@unibem.com.br\r\nReply-To: $email\r\nContent-Type: text/plain; charset=UTF-8\r\n";

    $enviado = @mail($para, $assunto, $corpo, $headers);
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UniBem | Suporte</title>
    <link rel="stylesheet" href="home.css">
    <link rel="stylesheet" href="style.css?v=3">
    <link rel="stylesheet" href="menu.css?v=8">
</head>
<body>
    <?php include 'topo.php'; ?>
    <div class="container-resultado">
        <h1>Atendimento UniBem</h1>
        <?php if (!empty($enviado)): ?>
            <div class="mensagem-sucesso">Mensagem enviada com sucesso para <strong>unibemoficial@gmail.com</strong>!</div>
        <?php else: ?>
            <div class="mensagem-erro">Não foi possível enviar pelo servidor local. Configure o SMTP no PHP ou use o FormSubmit.</div>
        <?php endif; ?>
        <a href="fale_conosco.html" class="botao-voltar">Voltar</a>
    </div>
</body>
</html>