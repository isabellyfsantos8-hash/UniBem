<?php

    session_start();
    require_once 'conexao.php';

    $mensagem = "";
    $tipo_mensagem = "";

    if ($_SERVER["REQUEST_METHOD"] == "POST") {

        if (isset($_POST['email']) && isset($_POST['senha']) &&
            !empty(trim($_POST['email'])) && !empty(trim($_POST['senha']))) {

            // Campos obrigatórios
            $email = trim($_POST['email']);
            $senha = trim($_POST['senha']);

            // Consulta o usuário pelo email
            $sql = "SELECT id_usuario, nome_usuario, email, senha FROM usuarios WHERE email = ?";

            if ($stmt = mysqli_prepare($conexao, $sql)) {

                mysqli_stmt_bind_param($stmt, "s", $param_email);

                // Definindo o valor do parâmetro
                $param_email = $email;

                // Execução da consulta
                if (mysqli_stmt_execute($stmt)) {

                    // Armazena o resultado da consulta
                    mysqli_stmt_store_result($stmt);

                    // Verifica se o email existe
                    if (mysqli_stmt_num_rows($stmt) == 1) {

                        // Associa as colunas às variáveis
                        mysqli_stmt_bind_result($stmt, $id, $nome_usuario, $email_usuario, $senha_banco);

                        mysqli_stmt_fetch($stmt);

                        // Verifica se a senha está correta
                        if (password_verify($senha, $senha_banco)) {

                            // Armazena os dados do usuário na sessão
                            session_regenerate_id(true);
                            $_SESSION['id_usuario'] = $id;
                            $_SESSION['nome_usuario'] = $nome_usuario;
                            $_SESSION['email'] = $email_usuario;

                            $mensagem = "Login realizado com sucesso!";
                            $tipo_mensagem = "sucesso";

                            // Redireciona para a página de doações
                            mysqli_stmt_close($stmt);
                            mysqli_close($conexao);
                            header("Location: doacoes.php");
                            exit();

                        } else {
                            $mensagem = "Erro ao fazer login: Senha incorreta.";
                            $tipo_mensagem = "erro";
                        }

                    } else {
                        $mensagem = "Erro ao fazer login: E-mail não cadastrado.";
                        $tipo_mensagem = "erro";
                    }

                } else {
                    $mensagem = "Erro ao executar a consulta: " . mysqli_stmt_error($stmt);
                    $tipo_mensagem = "erro";
                }

                // Fecha o Statement
                mysqli_stmt_close($stmt);

            } else {
                $mensagem = "Erro ao preparar a consulta: " . mysqli_error($conexao);
                $tipo_mensagem = "erro";
            }

        } else {
            $mensagem = "Erro: E-mail e senha são campos obrigatórios.";
            $tipo_mensagem = "erro";
        }

        // Fecha a conexão com o banco de dados
        mysqli_close($conexao);

    } else {
        $mensagem = "Acesso inválido ao script de processamento.";
        $tipo_mensagem = "erro";
    }

?>

<!DOCTYPE html>
<html lang="pt-BR">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Resultado do Login</title>
        <link rel="stylesheet" href="home.css">
        <link rel="stylesheet" href="style.css?v=3">
        <link rel="stylesheet" href="menu.css?v=8">
    </head>

    <body>
        <?php include 'topo.php'; ?>

        <div class="container-resultado">

            <h1>Resultado do Login</h1>

            <?php

            // Verifica se existe uma mensagem para exibir
            if (!empty($mensagem)) {

                // Exibe a mensagem dentro de uma div com a classe CSS apropriada
                echo "<div class='mensagem-" . htmlspecialchars($tipo_mensagem) . "'>" .
                     htmlspecialchars($mensagem) . "</div>";
            }

            ?>

            <a href="login.html" class="botao-voltar">Voltar para o Login</a>

        </div>

    </body>

</html>
