<?php
session_start();
if (!isset($_SESSION['id_usuario'])) { header("Location: login.html"); exit(); }
require_once 'conexao.php';

$st = mysqli_prepare($conexao, "SELECT nome_usuario, email, telefone, data_nasc, cep, endereco, estado, cidade, foto_perfil FROM usuarios WHERE id_usuario = ?");
mysqli_stmt_bind_param($st, "i", $_SESSION['id_usuario']);
mysqli_stmt_execute($st);
$u = mysqli_fetch_assoc(mysqli_stmt_get_result($st));
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>UniBem - Meu perfil</title>
<link rel="stylesheet" href="home.css">
<link rel="stylesheet" href="style.css?v=3">
<link rel="stylesheet" href="menu.css?v=8">
</head>
<body>
<?php include 'topo.php'; ?>
<main class="narrow">
  <form class="form-card" action="processa_perfil.php" method="POST" enctype="multipart/form-data">
    <h1>Meu perfil</h1>
    <div class="perfil-foto">
      <?php if ($u['foto_perfil']): ?><img class="avatar-lg" src="<?= e(foto_url($u['foto_perfil'])) ?>" alt="Foto de perfil">
      <?php else: ?><div class="avatar-lg"><?= e(mb_strtoupper(mb_substr($u['nome_usuario'], 0, 1))) ?></div><?php endif; ?>
      <label>Alterar foto<input type="file" name="foto" accept="image/*"></label>
    </div>
    <label>Nome<input type="text" name="nome_usuario" maxlength="255" value="<?= e($u['nome_usuario']) ?>" required></label>
    <label>E-mail<input type="email" name="email" maxlength="100" value="<?= e($u['email']) ?>" required></label>
    <div class="row2">
      <label>Telefone<input type="tel" name="telefone" maxlength="20" value="<?= e($u['telefone']) ?>"></label>
      <label>Data de nascimento<input type="date" name="data_nasc" value="<?= e($u['data_nasc']) ?>" required></label>
    </div>
    <div class="row2">
      <label>CEP<input type="text" name="cep" pattern="[0-9]{8}" maxlength="8" value="<?= e($u['cep']) ?>" required></label>
      <label>Estado<select name="estado" required>
        <?php foreach ($ESTADOS as $uf): ?><option <?= $u['estado'] === $uf ? 'selected' : '' ?>><?= $uf ?></option><?php endforeach; ?></select></label>
    </div>
    <label>Endereço<input type="text" name="endereco" maxlength="255" value="<?= e($u['endereco']) ?>" required></label>
    <label>Cidade<input type="text" name="cidade" maxlength="100" value="<?= e($u['cidade']) ?>" required></label>

    <h2>Alterar senha <small class="muted">(deixe em branco para manter)</small></h2>
    <label>Senha atual<input type="password" name="senha_atual"></label>
    <div class="row2">
      <label>Nova senha<input type="password" name="nova_senha" minlength="8"></label>
      <label>Confirmar nova senha<input type="password" name="confirmar_nova_senha" minlength="8"></label>
    </div>
    <button type="submit" class="btn">Salvar alterações</button>
  </form>
</main>
</body>
</html>
