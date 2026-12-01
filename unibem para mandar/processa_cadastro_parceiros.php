<?php

    session_start();
    require_once 'conexao.php';

    $mensagem = "";
    $tipo_mensagem = "";

    if ($_SERVER["REQUEST_METHOD"]=="POST") {
        if (isset($_POST['nome_empresa']) && isset($_POST['nome_responsavel']) && isset($_POST['endereco']) && isset($_POST['cnpj']) && isset($_POST['email']) && isset($_POST['senha']) && isset($_POST['estado']) && isset($_POST['cidade']) 
            && !empty(trim($_POST['nome_empresa'])) && !empty(trim($_POST['nome_responsavel'])) && !empty(trim($_POST['endereco'])) && !empty(trim($_POST['cnpj'])) && !empty(trim($_POST['email'])) && !empty(trim($_POST['senha'])) && !empty(trim($_POST['estado'])) && !empty(trim($_POST['cidade']))) {
                //Campos obrigatórios
                $nome_empresa = trim($_POST['nome_empresa']);
                $nome_responsavel = trim($_POST['nome_responsavel']);
                $endereco = trim($_POST['endereco']);
                $cnpj = preg_replace('/\D/', '', trim($_POST['cnpj'])); //somente números
                $email = trim($_POST['email']);
                $senha = trim($_POST['senha']);
                $estado = trim($_POST['estado']);
                $cidade = trim($_POST['cidade']);
                $confirmar_senha = isset($_POST['confirmar_senha']) ? trim($_POST['confirmar_senha']) : "";

                //Campos não obrigatórios
                $telefone = isset($_POST['telefone']) && !empty(trim($_POST['telefone'])) ? trim($_POST['telefone']) : NULL;

                //Validações extras
                if(strlen($cnpj) != 14){
                    $mensagem = "Erro: O CNPJ deve ter 14 números.";
                    $tipo_mensagem = "erro";
                } elseif($senha !== $confirmar_senha){
                    $mensagem = "Erro: As senhas não conferem.";
                    $tipo_mensagem = "erro";
                } elseif(strlen($senha) < 8){
                    $mensagem = "Erro: A senha deve ter no mínimo 8 caracteres.";
                    $tipo_mensagem = "erro";
                } elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){
                    $mensagem = "Erro: E-mail inválido.";
                    $tipo_mensagem = "erro";
                }

                if($tipo_mensagem !== "erro"){
                    $sql = "INSERT INTO parceiros(nome_empresa, nome_responsavel, telefone, endereco, cnpj, email, estado, cidade, senha) VALUES(?,?,?,?,?,?,?,?,?)";

                    if($stmt = mysqli_prepare($conexao,$sql)) {
                        mysqli_stmt_bind_param($stmt, "sssssssss",$param_nome_empresa,$param_nome_responsavel,$param_telefone,$param_endereco,$param_cnpj,$param_email,$param_estado,$param_cidade,$param_senha);

                        //Definindo os valores dos parâmetros às variáveis que serão atribuídas
                        $param_nome_empresa = $nome_empresa;
                        $param_nome_responsavel = $nome_responsavel;
                        $param_telefone = $telefone;
                        $param_endereco = $endereco;
                        $param_cnpj = $cnpj;
                        $param_email = $email;
                        $param_estado = $estado;
                        $param_cidade = $cidade;
                        $param_senha = password_hash($senha, PASSWORD_DEFAULT);

                        //Execução da consulta
                        if(mysqli_stmt_execute($stmt)){
                            //Define a mensagem de sucesso, caso a execução seja bem-sucedida
                            $mensagem = "Parceiro Cadastrado com sucesso!";
                            $tipo_mensagem = "sucesso";
                        }else{
                            //Mensagem de erro, caso ocorra um erro na execução
                            if(mysqli_errno($conexao) == 1062){
                                $mensagem = "Erro ao Cadastrar: O e-mail informado ('".$email."') já existe na base de dados.";
                            }else{
                                $mensagem = "Erro ao cadastrar o parceiro: " . mysqli_stmt_error($stmt);
                            }
                            $tipo_mensagem = "erro";
                        }
                        //Fecha o Statement
                        mysqli_stmt_close($stmt);
                    }else {
                        $mensagem = "Erro ao preparar a consulta: " .mysqli_error($conexao);
                        $tipo_mensagem = "erro";
                    }
                }
    }else{
        $mensagem = "Erro: Nome da empresa, nome do responsável, endereço, cnpj, email, senha, estado e cidade são campos obrigatórios.";
        $tipo_mensagem = "erro";
    }

    //Fecha a conexão com o banco de dados
    mysqli_close($conexao);

    }else{
        $mensagem = "Acesso inválido ao script de processamento.";
        $tipo_mensagem = "erro";
    }
?>

<!DOCTYPE html>
<html lang="pt-BR">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Resultado do Cadastro</title>
        <link rel="stylesheet" href="home.css">
        <link rel="stylesheet" href="style.css?v=3">
        <link rel="stylesheet" href="menu.css?v=8">
    </head>    
    <body>
        <?php include 'topo.php'; ?>
        <div class="container-resultado">
            <h1>Resultado do Cadastro</h1>

            <?php
            //htmlspecialchars() previne XSS caso a mensagem contenha dados do usuário
            if(!empty($mensagem)){
                echo "<div class='mensagem-".htmlspecialchars($tipo_mensagem)."'>".htmlspecialchars($mensagem)."</div>";
            }
            ?>
            <a href="cadastro_parceiro.html" class="botao-voltar">Voltar para o Cadastro</a>
        </div>
    </body>
</html>
