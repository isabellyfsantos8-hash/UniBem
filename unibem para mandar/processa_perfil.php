<?php

    session_start();
    require_once 'conexao.php';

    if(!isset($_SESSION['id_usuario'])){ header("Location: login.html"); exit(); }

    $id_usuario = $_SESSION['id_usuario'];
    $mensagem = "";
    $tipo_mensagem = "";
    $diretorio_uploads="uploads/";
    $nome_arquivo_foto = NULL; //nova foto (se enviada)

    if(!is_dir($diretorio_uploads)){ mkdir($diretorio_uploads, 0755, true); }

    if ($_SERVER["REQUEST_METHOD"]=="POST") {
        if (isset($_POST['nome_usuario']) && isset($_POST['email']) && isset($_POST['data_nasc']) && isset($_POST['cep']) && isset($_POST['endereco']) && isset($_POST['estado']) && isset($_POST['cidade'])
            && !empty(trim($_POST['nome_usuario'])) && !empty(trim($_POST['email'])) && !empty(trim($_POST['data_nasc'])) && !empty(trim($_POST['cep'])) && !empty(trim($_POST['endereco'])) && !empty(trim($_POST['estado'])) && !empty(trim($_POST['cidade']))) {

            $nome_usuario = trim($_POST['nome_usuario']);
            $email = trim($_POST['email']);
            $data_nasc = trim($_POST['data_nasc']);
            $cep = trim($_POST['cep']);
            $endereco = trim($_POST['endereco']);
            $estado = trim($_POST['estado']);
            $cidade = trim($_POST['cidade']);
            $telefone = isset($_POST['telefone']) && !empty(trim($_POST['telefone'])) ? trim($_POST['telefone']) : NULL;

            //Dados atuais (foto e senha)
            $st = mysqli_prepare($conexao, "SELECT foto_perfil, senha FROM usuarios WHERE id_usuario = ?");
            mysqli_stmt_bind_param($st, "i", $id_usuario);
            mysqli_stmt_execute($st);
            $atual = mysqli_fetch_assoc(mysqli_stmt_get_result($st));
            mysqli_stmt_close($st);
            $foto_final = $atual['foto_perfil'];
            $senha_final = $atual['senha'];

            if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
                $mensagem = "Erro: E-mail inválido."; $tipo_mensagem = "erro";
            } elseif(!preg_match('/^[0-9]{8}$/', $cep)){
                $mensagem = "Erro: O CEP deve ter 8 números."; $tipo_mensagem = "erro";
            }

            //Troca de senha (opcional)
            if($tipo_mensagem !== "erro" && !empty(trim(isset($_POST['nova_senha']) ? $_POST['nova_senha'] : ''))){
                $senha_atual = isset($_POST['senha_atual']) ? trim($_POST['senha_atual']) : "";
                $nova_senha = trim($_POST['nova_senha']);
                $confirmar = isset($_POST['confirmar_nova_senha']) ? trim($_POST['confirmar_nova_senha']) : "";
                if(!password_verify($senha_atual, $atual['senha'])){
                    $mensagem = "Erro: A senha atual está incorreta."; $tipo_mensagem = "erro";
                } elseif(strlen($nova_senha) < 8){
                    $mensagem = "Erro: A nova senha deve ter no mínimo 8 caracteres."; $tipo_mensagem = "erro";
                } elseif($nova_senha !== $confirmar){
                    $mensagem = "Erro: As novas senhas não conferem."; $tipo_mensagem = "erro";
                } else {
                    $senha_final = password_hash($nova_senha, PASSWORD_DEFAULT);
                }
            }

            //Upload da nova foto de perfil (opcional)
            if($tipo_mensagem !== "erro" && isset($_FILES['foto']) && $_FILES['foto']['error'] == UPLOAD_ERR_OK && $_FILES['foto']['size'] > 0){
                $arquivo_tmp = $_FILES['foto']['tmp_name'];
                $extensao = strtolower(pathinfo(basename($_FILES['foto']['name']), PATHINFO_EXTENSION));
                $extensoes_permitidas = ['jpg','jpeg','png','gif'];

                if(in_array($extensao,$extensoes_permitidas) && @getimagesize($arquivo_tmp) !== false){
                    $nome_arquivo_foto = uniqid()."_".time().".".$extensao;
                    if(move_uploaded_file($arquivo_tmp,$diretorio_uploads.$nome_arquivo_foto)){
                        $foto_final = $nome_arquivo_foto;
                    } else {
                        $mensagem = "Erro: Não foi possível mover o arquivo da foto para o destino.";
                        $tipo_mensagem = "erro"; $nome_arquivo_foto = NULL;
                    }
                } else {
                    $mensagem = "Erro: Tipo de arquivo da foto não permitido. Use JPG,JPEG,PNG ou GIF.";
                    $tipo_mensagem = "erro";
                }
            } elseif($tipo_mensagem !== "erro" && isset($_FILES['foto']) && $_FILES['foto']['error'] != UPLOAD_ERR_NO_FILE && $_FILES['foto']['error'] != UPLOAD_ERR_OK){
                $mensagem = "Erro no upload da foto: Código ".$_FILES['foto']['error']; $tipo_mensagem = "erro";
            }

            if($tipo_mensagem !== "erro"){
                $sql = "UPDATE usuarios SET nome_usuario=?, email=?, telefone=?, data_nasc=?, cep=?, endereco=?, estado=?, cidade=?, foto_perfil=?, senha=? WHERE id_usuario=?";
                if($stmt = mysqli_prepare($conexao,$sql)) {
                    mysqli_stmt_bind_param($stmt, "ssssssssssi",$param_nome_usuario,$param_email,$param_telefone,$param_data_nasc,$param_cep,$param_endereco,$param_estado,$param_cidade,$param_foto,$param_senha,$param_id);

                    $param_nome_usuario = $nome_usuario;
                    $param_email = $email;
                    $param_telefone = $telefone;
                    $param_data_nasc = $data_nasc;
                    $param_cep = $cep;
                    $param_endereco = $endereco;
                    $param_estado = $estado;
                    $param_cidade = $cidade;
                    $param_foto = $foto_final;
                    $param_senha = $senha_final;
                    $param_id = $id_usuario;

                    if(mysqli_stmt_execute($stmt)){
                        $mensagem = "Perfil atualizado com sucesso!";
                        $tipo_mensagem = "sucesso";
                        $_SESSION['nome_usuario'] = $nome_usuario;
                        $_SESSION['email'] = $email;
                        //Apaga a foto antiga, se foi trocada
                        if($nome_arquivo_foto && $atual['foto_perfil'] && file_exists($diretorio_uploads.$atual['foto_perfil'])){
                            unlink($diretorio_uploads.$atual['foto_perfil']);
                        }
                    }else{
                        if(mysqli_errno($conexao) == 1062){
                            $mensagem = "Erro: O e-mail informado ('".$email."') já está em uso.";
                        }else{
                            $mensagem = "Erro ao atualizar o perfil: " . mysqli_stmt_error($stmt);
                        }
                        $tipo_mensagem = "erro";
                        if($nome_arquivo_foto && file_exists($diretorio_uploads.$nome_arquivo_foto)){ unlink($diretorio_uploads.$nome_arquivo_foto); }
                    }
                    mysqli_stmt_close($stmt);
                }else {
                    $mensagem = "Erro ao preparar a consulta: " .mysqli_error($conexao);
                    $tipo_mensagem = "erro";
                }
            } elseif($nome_arquivo_foto && file_exists($diretorio_uploads.$nome_arquivo_foto)){
                unlink($diretorio_uploads.$nome_arquivo_foto);
            }
        }else{
            $mensagem = "Erro: Nome, email, data de nascimento, cep, endereço, estado e cidade são campos obrigatórios.";
            $tipo_mensagem = "erro";
        }
        mysqli_close($conexao);
    }else{
        $mensagem = "Acesso inválido ao script de processamento.";
        $tipo_mensagem = "erro";
    }

    //Volta ao perfil mostrando a mensagem
    $_SESSION['flash'] = [$tipo_mensagem, $mensagem];
    header("Location: perfil.php");
    exit();
?>
