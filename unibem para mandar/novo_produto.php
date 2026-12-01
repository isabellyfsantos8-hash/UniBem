<?php
session_start();
if (!isset($_SESSION['id_usuario'])) { header("Location: login.html"); exit(); }
require_once 'conexao.php';

//Pré-preenche doador e localização com os dados da conta
$st = mysqli_prepare($conexao, "SELECT nome_usuario, cidade, estado FROM usuarios WHERE id_usuario = ?");
mysqli_stmt_bind_param($st, "i", $_SESSION['id_usuario']);
mysqli_stmt_execute($st);
$u = mysqli_fetch_assoc(mysqli_stmt_get_result($st));
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>UniBem - Doar um item</title>
<link rel="stylesheet" href="home.css">
<link rel="stylesheet" href="style.css?v=3">
<link rel="stylesheet" href="menu.css?v=8">
</head>
<body>
<?php include 'topo.php'; ?>
<main class="narrow">
  <form class="form-card" action="processa_produtos.php" method="POST" enctype="multipart/form-data">
    <h1>Doar um item</h1>
    <p class="muted">Publique o que você quer doar. Outras pessoas poderão solicitar.</p>
    <label>Foto do item *<input type="file" name="foto" accept="image/*" required></label>
    <label>Nome do item *<input type="text" name="nome_produto" maxlength="255" required></label>
    <label>Descrição<input type="text" name="descricao_produto" maxlength="255"></label>
    <div class="row2">
      <label>Categoria *<select name="categoria_produto" required>
        <option value="">Selecione</option><option>Higiene</option><option>Roupas femininas</option><option>Roupas masculinas</option><option>Calçados</option></select></label>
      <label>Tipo *<input type="text" name="tipo_produto" maxlength="100" placeholder="Ex.: Calça jeans, Cobertor" required></label>
    </div>
    <div class="row2">
      <label>Tamanho<input type="text" name="tamanho_produto" maxlength="10" placeholder="Ex.: M, 42"></label>
      <label>Cor<input type="text" name="cor_produto" maxlength="100"></label>
    </div>
    <div class="row2">
      <label>Estado do item *<select name="estado_produto" required>
        <option value="">Selecione</option><option>Novo</option><option>Seminovo</option><option>Usado - bom estado</option></select></label>
      <label>Quantidade *<input type="text" name="quantidade_produto" maxlength="100" value="1" required></label>
    </div>
    <label>Localização *<input type="text" name="localizacao_produto" maxlength="100" value="<?= e($u['cidade'] . ' - ' . $u['estado']) ?>" required></label>
    <label>Nome do doador *<input type="text" name="doador" maxlength="100" value="<?= e($u['nome_usuario']) ?>" required></label>
    <label>Disponível até *<input type="date" name="disponibilidade" min="<?= date('Y-m-d') ?>" required></label>
    <button type="submit" class="btn">Publicar doação</button>
  </form>
</main>
</body>
</html>
