<?php

    session_start();
    require_once 'conexao.php';

    $mensagem = "";
    $tipo_mensagem = "";
    $diretorio_uploads="uploads/";
    $nome_arquivo_foto = NULL;

    //Garante que a pasta de uploads exista
    if(!is_dir($diretorio_uploads)){ mkdir($diretorio_uploads, 0755, true); }

    if ($_SERVER["REQUEST_METHOD"]=="POST") {
        if (isset($_POST['nome_usuario']) && isset($_POST['email']) && isset($_POST['senha']) && isset($_POST['data_nasc']) && isset($_POST['cep']) && isset($_POST['endereco']) && isset($_POST['estado']) && isset($_POST['cidade'])  
            && !empty(trim($_POST['nome_usuario'])) && !empty(trim($_POST['email'])) && !empty(trim($_POST['senha'])) && !empty(trim($_POST['data_nasc'])) && !empty(trim($_POST['cep'])) && !empty(trim($_POST['endereco'])) && !empty(trim($_POST['estado'])) && !empty(trim($_POST['cidade']))) {
                //Campos obrigatórios
                $nome_usuario = trim($_POST['nome_usuario']);
                $email = trim($_POST['email']);
                $senha = trim($_POST['senha']);
                $data_nasc = trim($_POST['data_nasc']);
                $cep = trim($_POST['cep']);
                $endereco = trim($_POST['endereco']);
                $estado = trim($_POST['estado']);
                $cidade = trim($_POST['cidade']);
                $confirmar_senha = isset($_POST['confirmar_senha']) ? trim($_POST['confirmar_senha']) : "";

                //Validações extras
                if($senha !== $confirmar_senha){
                    $mensagem = "Erro: As senhas não conferem.";
                    $tipo_mensagem = "erro";
                } elseif(strlen($senha) < 8){
                    $mensagem = "Erro: A senha deve ter no mínimo 8 caracteres.";
                    $tipo_mensagem = "erro";
                } elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){
                    $mensagem = "Erro: E-mail inválido.";
                    $tipo_mensagem = "erro";
                } elseif(!preg_match('/^[0-9]{8}$/', $cep)){
                    $mensagem = "Erro: O CEP deve ter 8 números.";
                    $tipo_mensagem = "erro";
                } else {
                    // Aceita dd/mm/aaaa (formulário) ou aaaa-mm-dd e grava no formato do MySQL
                    $data_obj = DateTime::createFromFormat('!d/m/Y', $data_nasc) ?: DateTime::createFromFormat('!Y-m-d', $data_nasc);
                    $erros_data = DateTime::getLastErrors();
                    if(!$data_obj || ($erros_data && ($erros_data['warning_count'] || $erros_data['error_count'])) || $data_obj > new DateTime('today') || (int)$data_obj->format('Y') < 1900){
                        $mensagem = "Erro: Data de nascimento inválida. Use o formato dd/mm/aaaa.";
                        $tipo_mensagem = "erro";
                    } else {
                        $data_nasc = $data_obj->format('Y-m-d');
                    }
                }

                //Campos não obrigatórios
                $telefone = isset($_POST['telefone']) && !empty(trim($_POST['telefone'])) ? trim($_POST['telefone']) : NULL;

                //Upload da foto de perfil
                if($tipo_mensagem !== "erro" && isset($_FILES['foto'])&& $_FILES['foto']['error'] == UPLOAD_ERR_OK && $_FILES['foto']['size'] > 0){
                    $arquivo_tmp = $_FILES['foto']['tmp_name']; //pega o nome temporário do arquivo no servidor.
                    $nome_original = basename($_FILES['foto']['name']);
                    $extensao = strtolower(pathinfo($nome_original, PATHINFO_EXTENSION));//obtém a extensão do arquivo
                    $extensoes_permitidas = ['jpg','jpeg','png','gif']; //Define as extensões permitidas

                    //Valida a extensão do arquivo
                    if(in_array($extensao,$extensoes_permitidas)){
                        $nome_arquivo_foto = uniqid()."_".time().".".$extensao; //uniqid() gera um ID único baseado no tempo real.
                        $caminho_destino = $diretorio_uploads.$nome_arquivo_foto;//Define o caminho onde o arquivo será salvo.

                        //tenta mover o arquivo do local temporário para o diretório de uploads.
                        if (move_uploaded_file($arquivo_tmp,$caminho_destino)){
                            $mensagem = "Upload bem-sucedido." ;
                            $tipo_mensagem = "sucesso";
                        } else{
                            // Falha ao mover o arquivo
                            $mensagem = "Erro: Não foi possível mover o arquivo da foto para o destino.";
                            $tipo_mensagem = "erro";
                            $nome_arquivo_foto = NULL; 
                        }
                    } else{
                        //Extensão de arquivo não permitida.
                        $mensagem = "Erro: Tipo de arquivo da foto não permitido. Use JPG,JPEG,PNg ou GIF.";
                        $tipo_mensagem = "erro";
                        $nome_arquivo_foto = NULL;
                    }
                } elseif(isset($_FILES['foto']) && $_FILES['foto']['error'] != UPLOAD_ERR_NO_FILE && 
                $_FILES['foto']['error'] != UPLOAD_ERR_OK){
                    //Se um arquivo foi selecionado mas houve outro erro de upload(ex: tamanho excedido no php.ini)
                    $mensagem = "Erro no upload da foto: Código ".$_FILES['foto']['error'];
                    $tipo_mensagem = "erro";
                    $nome_arquivo_foto = NULL;
                }
                if($tipo_mensagem !== "erro"){
                    $sql = "INSERT INTO usuarios(nome_usuario, email, senha, telefone, data_nasc, cep, endereco, estado, cidade, foto_perfil) VALUES(?,?,?,?,?,?,?,?,?,?)";

                    if($stmt = mysqli_prepare($conexao,$sql)) {
                        mysqli_stmt_bind_param($stmt, "ssssssssss",$param_nome_usuario,$param_email,$param_senha,$param_telefone,$param_data_nasc,$param_cep,$param_endereco,$param_estado,$param_cidade,$param_foto);

                        //Definindo os valores dos parâmetros às variáveis que serão atribuídas
                        $param_nome_usuario = $nome_usuario;
                        $param_email = $email;
                        $param_senha = password_hash($senha, PASSWORD_DEFAULT); //senha criptografada (o login usa password_verify)
                        $param_telefone = $telefone;
                        $param_data_nasc = $data_nasc;
                        $param_cep = $cep;
                        $param_endereco = $endereco;
                        $param_estado = $estado;
                        $param_cidade = $cidade;
                        $param_foto = $nome_arquivo_foto;

                        //Execução da consulta
                        if(mysqli_stmt_execute($stmt)){
                            //Define a mensagem de sucesso, caso a execução seja bem-sucedida
                            $mensagem = "Usuário Cadastrado com sucesso!";
                            $tipo_mensagem = "sucesso";
                        }else{
                            //Mensagem de erro, caso ocorra um erro na execução
                            if(mysqli_errno($conexao) == 1062){
                                $mensagem = "Erro ao Cadastrar: O e-mail informado ('".htmlspecialchars($email)."') já existe na base de dados.";
                            }else{
                                $mensagem = "Erro ao cadastrar o cliente: " . mysqli_stmt_error($stmt);
                            }
                            $tipo_mensagem = "erro";
                            if($nome_arquivo_foto && file_exists($diretorio_uploads.$nome_arquivo_foto)) {
                                unlink($diretorio_uploads.$nome_arquivo_foto);
                            }
                        }
                        //Fecha o Statement
                        mysqli_stmt_close($stmt);
                    }else {
                        $mensagem = "Erro ao preparar a consulta: " .mysqli_error($conexao);
                        $tipo_mensagem = "erro";
                        if($nome_arquivo_foto && file_exists($diretorio_uploads.$nome_arquivo_foto)){
                            unlink($diretorio_uploads.$nome_arquivo_foto);
                        }
                    }
                }
    }else{
        $mensagem = "Erro: Nome, email, senha, data de nascimento, cep, endereço, estado e cidade são campos obrigatórios.";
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
            //verifica se existe uma mensagem para exibir
            if(!empty($mensagem)){
                //Exibe a mensagem dentro de uma div com a classe CSS apropriada
                //('mensagem sucesso ou erro')
                //htmlspecialchars() é usado para prevenir XSS caso a mensagem contenha
                //dados do usuário(como o e-mail no erro de duplicação).
                echo "<div class='mensagem-".htmlspecialchars($tipo_mensagem)."'>".htmlspecialchars($mensagem)."</div>";
            }
            ?>
            <?php if($tipo_mensagem === "sucesso"){ ?>
                <a href="login.html" class="botao-voltar">Ir para o Login</a>
            <?php } else { ?>
                <a href="cadastro.html" class="botao-voltar">Voltar para o Cadastro</a>
            <?php } ?>
        </div>
    </body>
</html>