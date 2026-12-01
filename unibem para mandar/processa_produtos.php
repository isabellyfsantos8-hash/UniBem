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

        if(!isset($_SESSION['id_usuario'])){
            $mensagem = "Erro: Você precisa estar logado para cadastrar um item.";
            $tipo_mensagem = "erro";
        }
        elseif (isset($_POST['nome_produto']) && isset($_POST['categoria_produto']) && isset($_POST['tipo_produto']) && isset($_POST['estado_produto']) && isset($_POST['quantidade_produto']) && isset($_POST['localizacao_produto']) && isset($_POST['doador']) && isset($_POST['disponibilidade'])
            && !empty(trim($_POST['nome_produto'])) && !empty(trim($_POST['categoria_produto'])) && !empty(trim($_POST['tipo_produto'])) && !empty(trim($_POST['estado_produto'])) && !empty(trim($_POST['quantidade_produto'])) && !empty(trim($_POST['localizacao_produto'])) && !empty(trim($_POST['doador'])) && !empty(trim($_POST['disponibilidade']))) {
                //Campos obrigatórios (a foto do produto vem em $_FILES, tratada abaixo)
                $nome_produto = trim($_POST['nome_produto']);
                $categoria_produto = trim($_POST['categoria_produto']);
                $tipo_produto = trim($_POST['tipo_produto']);
                $estado_produto = trim($_POST['estado_produto']);
                $quantidade_produto = trim($_POST['quantidade_produto']);
                $localizacao_produto = trim($_POST['localizacao_produto']);
                $doador = trim($_POST['doador']);
                $disponibilidade = trim($_POST['disponibilidade']);
                $id_usuario = $_SESSION['id_usuario'];

                //Campos não obrigatórios
                $descricao_produto = isset($_POST['descricao_produto']) && !empty(trim($_POST['descricao_produto'])) ? trim($_POST['descricao_produto']) : NULL;
                $tamanho_produto = isset($_POST['tamanho_produto']) && !empty(trim($_POST['tamanho_produto'])) ? trim($_POST['tamanho_produto']) : NULL;
                $cor_produto = isset($_POST['cor_produto']) && !empty(trim($_POST['cor_produto'])) ? trim($_POST['cor_produto']) : NULL;

                //Upload da foto do produto (obrigatória, pois a coluna foto_produto é NOT NULL)
                if(isset($_FILES['foto'])&& $_FILES['foto']['error'] == UPLOAD_ERR_OK && $_FILES['foto']['size'] > 0){
                    $arquivo_tmp = $_FILES['foto']['tmp_name']; //pega o nome temporário do arquivo no servidor.
                    $nome_original = basename($_FILES['foto']['name']);
                    $extensao = strtolower(pathinfo($nome_original, PATHINFO_EXTENSION));//obtém a extensão do arquivo
                    $extensoes_permitidas = ['jpg','jpeg','png','gif']; //Define as extensões permitidas

                    //Valida a extensão do arquivo e se é realmente uma imagem
                    if(in_array($extensao,$extensoes_permitidas) && @getimagesize($arquivo_tmp) !== false){
                        $nome_arquivo_foto = uniqid()."_".time().".".$extensao; //uniqid() gera um ID único baseado no tempo real.
                        $caminho_destino = $diretorio_uploads.$nome_arquivo_foto;//Define o caminho onde o arquivo será salvo.

                        //tenta mover o arquivo do local temporário para o diretório de uploads.
                        if (!move_uploaded_file($arquivo_tmp,$caminho_destino)){
                            // Falha ao mover o arquivo
                            $mensagem = "Erro: Não foi possível mover o arquivo da foto para o destino.";
                            $tipo_mensagem = "erro";
                            $nome_arquivo_foto = NULL; 
                        }
                    } else{
                        //Extensão de arquivo não permitida.
                        $mensagem = "Erro: Tipo de arquivo da foto não permitido. Use JPG,JPEG,PNG ou GIF.";
                        $tipo_mensagem = "erro";
                        $nome_arquivo_foto = NULL;
                    }
                } elseif(isset($_FILES['foto']) && $_FILES['foto']['error'] != UPLOAD_ERR_NO_FILE && 
                $_FILES['foto']['error'] != UPLOAD_ERR_OK){
                    //Se um arquivo foi selecionado mas houve outro erro de upload(ex: tamanho excedido no php.ini)
                    $mensagem = "Erro no upload da foto: Código ".$_FILES['foto']['error'];
                    $tipo_mensagem = "erro";
                    $nome_arquivo_foto = NULL;
                } else {
                    $mensagem = "Erro: A foto do produto é obrigatória.";
                    $tipo_mensagem = "erro";
                }

                if($tipo_mensagem !== "erro"){
                    $sql = "INSERT INTO produtos(foto_produto, nome_produto, descricao_produto, categoria_produto, tamanho_produto, cor_produto, tipo_produto, estado_produto, quantidade_produto, localizacao_produto, doador, disponibilidade, id_usuario) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?)";

                    if($stmt = mysqli_prepare($conexao,$sql)) {
                        mysqli_stmt_bind_param($stmt, "ssssssssssssi",$param_foto_produto,$param_nome_produto,$param_descricao_produto,$param_categoria_produto,$param_tamanho_produto,$param_cor_produto,$param_tipo_produto,$param_estado_produto,$param_quantidade_produto,$param_localizacao_produto,$param_doador,$param_disponibilidade,$param_id_usuario);

                        //Definindo os valores dos parâmetros às variáveis que serão atribuídas
                        $param_foto_produto = $nome_arquivo_foto;
                        $param_nome_produto = $nome_produto;
                        $param_descricao_produto = $descricao_produto;
                        $param_categoria_produto = $categoria_produto;
                        $param_tamanho_produto = $tamanho_produto;
                        $param_cor_produto = $cor_produto;
                        $param_tipo_produto = $tipo_produto;
                        $param_estado_produto = $estado_produto;
                        $param_quantidade_produto = $quantidade_produto;
                        $param_localizacao_produto = $localizacao_produto;
                        $param_doador = $doador;
                        $param_disponibilidade = $disponibilidade;
                        $param_id_usuario = $id_usuario;

                        //Execução da consulta
                        if(mysqli_stmt_execute($stmt)){
                            //Define a mensagem de sucesso, caso a execução seja bem-sucedida
                            $mensagem = "Produto Cadastrado com sucesso!";
                            $tipo_mensagem = "sucesso";
                        }else{
                            //Mensagem de erro, caso ocorra um erro na execução
                            $mensagem = "Erro ao cadastrar o produto: " . mysqli_stmt_error($stmt);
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
        $mensagem = "Erro: Foto, nome, categoria, tipo, estado, quantidade, localização, doador e disponibilidade do produto são campos obrigatórios.";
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
            <?php if($tipo_mensagem === "sucesso"){ ?>
                <a href="doacoes.php" class="botao-voltar">Ver doações</a>
            <?php } else { ?>
                <a href="novo_produto.php" class="botao-voltar">Voltar</a>
            <?php } ?>
        </div>
    </body>
</html>
