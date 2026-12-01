<?php
session_start();
require_once 'conexao.php';

$id_produto = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$id_usuario = isset($_SESSION['id_usuario']) ? $_SESSION['id_usuario'] : 0;

$sql = "SELECT p.*,
        (SELECT COUNT(*) FROM favoritos f WHERE f.id_produto = p.id_produto AND f.id_usuario = ?) AS favorito,
        (SELECT COUNT(*) FROM solicitacoes s WHERE s.id_produto = p.id_produto AND s.id_usuario = ? AND s.status = 'pendente') AS ja_solicitou
        FROM produtos p WHERE p.id_produto = ?";
$stmt = mysqli_prepare($conexao, $sql);
mysqli_stmt_bind_param($stmt, "iii", $id_usuario, $id_usuario, $id_produto);
mysqli_stmt_execute($stmt);
$p = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>UniBem - Item</title>
<link rel="stylesheet" href="home.css">
<link rel="stylesheet" href="style.css?v=3">
<link rel="stylesheet" href="menu.css?v=8">
</head>
<body>
<?php include 'topo.php'; ?>
<main>
<?php if (!$p): ?>
  <p class="muted" style="margin:40px 0">Item não encontrado. <a href="doacoes.php">Voltar</a></p>
<?php else: $dono = ($p['id_usuario'] !== null && (int)$p['id_usuario'] === (int)$id_usuario); ?>
  <section class="detalhe">
    <img class="foto-grande" src="<?= e(foto_url($p['foto_produto'])) ?>" alt="<?= e($p['nome_produto']) ?>">
    <div class="info">
      <span class="category-label"><?= e($p['categoria_produto']) ?></span>
      <h1><?= e($p['nome_produto']) ?></h1>
      <p class="muted"><?= e($p['descricao_produto']) ?></p>
      <ul>
        <li><b>Tipo:</b> <?= e($p['tipo_produto']) ?></li>
        <li><b>Estado:</b> <?= e($p['estado_produto']) ?></li>
        <li><b>Quantidade:</b> <?= e($p['quantidade_produto']) ?></li>
        <?php if ($p['tamanho_produto']): ?><li><b>Tamanho:</b> <?= e($p['tamanho_produto']) ?></li><?php endif; ?>
        <?php if ($p['cor_produto']): ?><li><b>Cor:</b> <?= e($p['cor_produto']) ?></li><?php endif; ?>
        <li><b>Localização:</b> <?= e($p['localizacao_produto']) ?></li>
        <li><b>Doador:</b> <?= e($p['doador']) ?></li>
        <li><b>Disponível até:</b> <?= e(date('d/m/Y', strtotime($p['disponibilidade']))) ?></li>
        <li><b>Situação:</b> <?= e(ucfirst($p['status_produto'])) ?></li>
      </ul>

      <?php if ($logado ?? isset($_SESSION['id_usuario'])): ?>
        <form action="favoritar.php" method="POST" style="display:inline">
          <input type="hidden" name="id_produto" value="<?= (int)$p['id_produto'] ?>">
          <input type="hidden" name="voltar" value="produto.php?id=<?= (int)$p['id_produto'] ?>">
          <button class="btn btn-sec"><?= $p['favorito'] ? '&#9829; Remover dos favoritos' : '&#9825; Favoritar' ?></button>
        </form>
      <?php endif; ?>

      <div id="solicitacao" class="solicitacao-item">
      <?php if ($dono): ?>
        <p class="muted" style="margin-top:18px">Este item é seu. Gerencie as solicitações no <a href="painel.php">painel</a>.</p>
      <?php elseif ($p['status_produto'] !== 'disponivel'): ?>
        <p class="muted" style="margin-top:18px">Este item não está mais disponível.</p>
      <?php elseif ($p['ja_solicitou']): ?>
        <p class="muted" style="margin-top:18px">Você já solicitou este item. Acompanhe no <a href="painel.php">painel</a>.</p>
      <?php elseif (!isset($_SESSION['id_usuario'])): ?>
        <p style="margin-top:18px"><a class="btn" href="login.html">Entre para solicitar</a></p>
      <?php else: ?>
        <form action="solicitar.php" method="POST" class="form-card" style="margin-top:18px">
          <input type="hidden" name="id_produto" value="<?= (int)$p['id_produto'] ?>">
          <label>Mensagem ao doador (opcional)<input type="text" name="mensagem" maxlength="255" placeholder="Conte por que você precisa deste item"></label>
          <button class="btn" type="submit">Solicitar este item</button>
        </form>
      <?php endif; ?>
      </div>
    </div>
  </section>
<?php endif; ?>
</main>
</body>
</html>
