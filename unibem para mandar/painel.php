<?php
session_start();
if (!isset($_SESSION['id_usuario'])) { header("Location: login.html"); exit(); }
require_once 'conexao.php';
$id = $_SESSION['id_usuario'];

function consulta($conexao, $sql, $id) {
    $st = mysqli_prepare($conexao, $sql);
    mysqli_stmt_bind_param($st, "i", $id);
    mysqli_stmt_execute($st);
    return mysqli_stmt_get_result($st);
}

$minhas = consulta($conexao, "SELECT s.id_solicitacao, s.status, s.data_solicitacao, p.id_produto, p.nome_produto, p.foto_produto, d.nome_usuario AS doador_nome, d.email AS doador_email, d.telefone AS doador_tel
    FROM solicitacoes s JOIN produtos p ON p.id_produto = s.id_produto LEFT JOIN usuarios d ON d.id_usuario = p.id_usuario
    WHERE s.id_usuario = ? ORDER BY s.id_solicitacao DESC", $id);

$recebidas = consulta($conexao, "SELECT s.id_solicitacao, s.status, s.mensagem, p.nome_produto, u.nome_usuario, u.email, u.telefone
    FROM solicitacoes s JOIN produtos p ON p.id_produto = s.id_produto JOIN usuarios u ON u.id_usuario = s.id_usuario
    WHERE p.id_usuario = ? ORDER BY s.id_solicitacao DESC", $id);

$favoritos = consulta($conexao, "SELECT p.id_produto, p.nome_produto, p.foto_produto, p.localizacao_produto, p.status_produto
    FROM favoritos f JOIN produtos p ON p.id_produto = f.id_produto WHERE f.id_usuario = ? ORDER BY f.id_favorito DESC", $id);

$meus = consulta($conexao, "SELECT id_produto, nome_produto, foto_produto, status_produto FROM produtos WHERE id_usuario = ? ORDER BY id_produto DESC", $id);

function botao_acao($acao, $id_solicitacao, $rotulo, $classe = 'btn-sec') {
    return "<form action='processa_solicitacao.php' method='POST' style='display:inline'>
        <input type='hidden' name='id_solicitacao' value='" . (int)$id_solicitacao . "'>
        <input type='hidden' name='acao' value='" . $acao . "'>
        <button class='btn $classe'>$rotulo</button></form> ";
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>UniBem - Meu painel</title>
<link rel="stylesheet" href="home.css">
<link rel="stylesheet" href="style.css?v=3">
<link rel="stylesheet" href="menu.css?v=8">
</head>
<body>
<?php include 'topo.php'; ?>
<main class="painel">
  <h1>Meu painel</h1>

  <section>
    <h2>Minhas solicitações</h2>
    <?php if (mysqli_num_rows($minhas) === 0): ?><p class="muted">Você ainda não solicitou nenhum item.</p><?php endif; ?>
    <?php while ($s = mysqli_fetch_assoc($minhas)): ?>
      <div class="linha">
        <img class="mini" src="<?= e(foto_url($s['foto_produto'])) ?>" alt="">
        <div class="grow">
          <a href="produto.php?id=<?= (int)$s['id_produto'] ?>"><b><?= e($s['nome_produto']) ?></b></a>
          <div class="muted"><?= e(date('d/m/Y H:i', strtotime($s['data_solicitacao']))) ?></div>
          <?php if ($s['status'] === 'aceita'): ?>
            <div class="contato">Contato do doador: <?= e($s['doador_nome']) ?> · <?= e($s['doador_email']) ?><?= $s['doador_tel'] ? ' · ' . e($s['doador_tel']) : '' ?></div>
          <?php endif; ?>
        </div>
        <span class="status st-<?= e($s['status']) ?>"><?= e(ucfirst($s['status'])) ?></span>
        <?php if ($s['status'] === 'pendente') echo botao_acao('cancelar', $s['id_solicitacao'], 'Cancelar'); ?>
      </div>
    <?php endwhile; ?>
  </section>

  <section>
    <h2>Solicitações recebidas nos meus itens</h2>
    <?php if (mysqli_num_rows($recebidas) === 0): ?><p class="muted">Nenhuma solicitação recebida.</p><?php endif; ?>
    <?php while ($s = mysqli_fetch_assoc($recebidas)): ?>
      <div class="linha">
        <div class="grow">
          <b><?= e($s['nome_produto']) ?></b> — solicitado por <?= e($s['nome_usuario']) ?>
          <?php if ($s['mensagem']): ?><div class="muted">“<?= e($s['mensagem']) ?>”</div><?php endif; ?>
          <?php if ($s['status'] === 'aceita'): ?>
            <div class="contato">Contato: <?= e($s['email']) ?><?= $s['telefone'] ? ' · ' . e($s['telefone']) : '' ?></div>
          <?php endif; ?>
        </div>
        <span class="status st-<?= e($s['status']) ?>"><?= e(ucfirst($s['status'])) ?></span>
        <?php if ($s['status'] === 'pendente') { echo botao_acao('aceitar', $s['id_solicitacao'], 'Aceitar', ''); echo botao_acao('recusar', $s['id_solicitacao'], 'Recusar'); } ?>
      </div>
    <?php endwhile; ?>
  </section>

  <section>
    <h2>Meus favoritos</h2>
    <?php if (mysqli_num_rows($favoritos) === 0): ?><p class="muted">Você ainda não favoritou nada.</p><?php endif; ?>
    <?php while ($f = mysqli_fetch_assoc($favoritos)): ?>
      <div class="linha">
        <img class="mini" src="<?= e(foto_url($f['foto_produto'])) ?>" alt="">
        <div class="grow"><a href="produto.php?id=<?= (int)$f['id_produto'] ?>"><b><?= e($f['nome_produto']) ?></b></a><div class="muted"><?= e($f['localizacao_produto']) ?></div></div>
        <span class="status st-<?= e($f['status_produto']) ?>"><?= e(ucfirst($f['status_produto'])) ?></span>
      </div>
    <?php endwhile; ?>
  </section>

  <section>
    <h2>Itens que eu doei/publiquei</h2>
    <?php if (mysqli_num_rows($meus) === 0): ?><p class="muted">Você ainda não publicou itens. <a href="novo_produto.php">Doar um item</a></p><?php endif; ?>
    <?php while ($m = mysqli_fetch_assoc($meus)): ?>
      <div class="linha">
        <img class="mini" src="<?= e(foto_url($m['foto_produto'])) ?>" alt="">
        <div class="grow"><a href="produto.php?id=<?= (int)$m['id_produto'] ?>"><b><?= e($m['nome_produto']) ?></b></a></div>
        <span class="status st-<?= e($m['status_produto']) ?>"><?= e(ucfirst($m['status_produto'])) ?></span>
      </div>
    <?php endwhile; ?>
  </section>
</main>
</body>
</html>
