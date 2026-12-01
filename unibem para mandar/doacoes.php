<?php
session_start();
require_once 'conexao.php';

$id_usuario = isset($_SESSION['id_usuario']) ? $_SESSION['id_usuario'] : 0;
$q = trim(isset($_GET['q']) ? $_GET['q'] : '');
$cat = trim(isset($_GET['categoria']) ? $_GET['categoria'] : '');
$like = '%' . $q . '%';

$sql = "SELECT p.id_produto, p.foto_produto, p.nome_produto, p.categoria_produto, p.localizacao_produto, p.tamanho_produto, p.estado_produto,
        (SELECT COUNT(*) FROM favoritos f WHERE f.id_produto = p.id_produto AND f.id_usuario = ?) AS favorito
        FROM produtos p
        WHERE p.status_produto = 'disponivel' AND (p.nome_produto LIKE ? OR p.descricao_produto LIKE ?) AND (? = '' OR p.categoria_produto = ?)
        ORDER BY p.id_produto DESC";
$stmt = mysqli_prepare($conexao, $sql);
$resultado = false;
$erro_consulta = null;
if ($stmt === false) {
    $erro_consulta = mysqli_error($conexao);
} elseif (!mysqli_stmt_bind_param($stmt, "issss", $id_usuario, $like, $like, $cat, $cat)
    || !mysqli_stmt_execute($stmt)) {
    $erro_consulta = mysqli_stmt_error($stmt);
} else {
    $resultado = mysqli_stmt_get_result($stmt);
    if ($resultado === false) {
        $erro_consulta = mysqli_stmt_error($stmt);
    }
}
if ($stmt !== false) {
    mysqli_stmt_close($stmt);
}
if ($erro_consulta !== null) {
    http_response_code(503);
    error_log('UniBem: falha ao consultar doacoes: ' . $erro_consulta);
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>UniBem - Doações</title>
<link rel="stylesheet" href="home.css">
<link rel="stylesheet" href="style.css?v=3">
<link rel="stylesheet" href="menu.css?v=8">
</head>
<body>
<?php include 'topo.php'; ?>
<main>
  <section class="sec-space">
    <div class="sec-header">
      <div><span class="category-label">Doações disponíveis</span><h2>O que você precisa?</h2></div>
      <a class="btn-quero-doar" href="novo_produto.php">Quero doar →</a>
    </div>
    <form method="GET" class="busca" role="search">
      <input type="text" name="q" value="<?= e($q) ?>" placeholder="Buscar item..." aria-label="Buscar doações">
      <select name="categoria" aria-label="Categoria da doação">
        <option value="">Todas as categorias</option>
        <?php foreach (['Higiene','Roupas femininas','Roupas masculinas','Calçados'] as $c): ?>
          <option <?= $cat === $c ? 'selected' : '' ?>><?= e($c) ?></option>
        <?php endforeach; ?>
      </select>
      <button class="btn" type="submit">Buscar</button>
    </form>

    <?php if ($resultado === false): ?>
      <div class="mensagem-erro" role="alert">Não foi possível carregar as doações. Verifique a configuração do banco no XAMPP e tente novamente.</div>
    <?php else: ?>
    <?php if (mysqli_num_rows($resultado) === 0): ?>
      <p class="muted">Nenhum item encontrado.</p>
    <?php endif; ?>
    <div class="grid-produtos">
    <?php while ($p = mysqli_fetch_assoc($resultado)): ?>
      <article class="donation-card">
        <a href="produto.php?id=<?= (int)$p['id_produto'] ?>"><img class="foto" src="<?= e(foto_url($p['foto_produto'])) ?>" alt="<?= e($p['nome_produto']) ?>"></a>
        <div class="card-body">
          <h3><?= e($p['nome_produto']) ?></h3>
          <p><?= e($p['localizacao_produto']) ?> · <?= e($p['estado_produto']) ?></p>
          <span class="category-label"><?= e($p['categoria_produto']) ?></span>
          <div class="acoes">
            <a class="btn btn-sec" href="produto.php?id=<?= (int)$p['id_produto'] ?>">Ver detalhes</a>
            <a class="btn" href="produto.php?id=<?= (int)$p['id_produto'] ?>#solicitacao">Solicitar ajuda</a>
            <form action="favoritar.php" method="POST">
              <input type="hidden" name="id_produto" value="<?= (int)$p['id_produto'] ?>">
              <input type="hidden" name="voltar" value="doacoes.php">
              <button class="btn-fav <?= $p['favorito'] ? 'ativo' : '' ?>" title="Favoritar" aria-label="Favoritar <?= e($p['nome_produto']) ?>">&#9829;</button>
            </form>
          </div>
        </div>
      </article>
    <?php endwhile; ?>
    </div>
    <?php mysqli_free_result($resultado); ?>
    <?php endif; ?>
  </section>
</main>
<footer>
  <div class="footer-inner">
    <div>
      <strong style="color: var(--marrom); font-size: 18px;">Uni<span style="color: var(--laranja);">Bem</span></strong>
      <p>Juntos, o bem se multiplica.</p>
    </div>
    <div style="display: flex; gap: 16px; flex-wrap: wrap;">
      <a href="index.html">Início</a>
      <a href="pix.html">Doar via PIX</a>
      <a href="cadastro_parceiro.html">Seja Parceiro</a>
      <a href="sobre.html">Sobre Nós</a>
    </div>
    <p>© 2026 UniBem. Conectando pessoas e boas ações.</p>
  </div>
</footer>
</body>
</html>
