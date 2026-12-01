<?php
// Cabeçalho comum das páginas do site (inclua DEPOIS de session_start())
if (session_status() === PHP_SESSION_NONE) { session_start(); }

if (!function_exists('e')) {
    function e($texto) { return htmlspecialchars((string)$texto, ENT_QUOTES, 'UTF-8'); }
}
if (!function_exists('foto_url')) {
    function foto_url($arquivo) { return $arquivo ? 'uploads/' . rawurlencode($arquivo) : ''; }
}
$ESTADOS = ['AC','AL','AP','AM','BA','CE','DF','ES','GO','MA','MT','MS','MG','PA','PB','PR','PE','PI','RJ','RN','RS','RO','RR','SC','SP','SE','TO'];
$logado = isset($_SESSION['id_usuario']);
?>
<header class="topbar menu-php">
    <div class="topbar-inner">
        <a class="brand" href="index.html">
            <div class="brand-icon">♡</div>
            <div>
                <strong>Uni<span>Bem</span></strong>
                <small>Juntos, o bem se multiplica.</small>
            </div>
        </a>
        <nav class="app-nav" aria-label="Navegação principal">
            <a href="index.html">Início</a>
            <a href="doacoes.php"<?= basename($_SERVER['SCRIPT_NAME']) === 'doacoes.php' ? ' class="ativo" aria-current="page"' : '' ?>>Doações</a>
            <a href="pix.html">Doar via PIX</a>
            <a href="acompanhar_entrega.html">Acompanhar Entrega</a>
            <a href="fale_conosco.html">Fale Conosco</a>
            <a href="sobre.html">Sobre nós</a>
            <a href="seja_unibem.html">Seja Unibem</a>
        </nav>
        <div class="auth-buttons">
            <?php if ($logado): ?>
                <a href="novo_produto.php" class="auth-acento">+ Quero Doar</a>
                <a href="painel.php">Meu painel</a>
                <a href="perfil.php">Olá, <?= e(explode(' ', $_SESSION['nome_usuario'])[0]) ?></a>
                <a href="logout.php" style="background: #75686A;">Sair</a>
            <?php else: ?>
                <a href="login.html">Entrar</a>
                <a href="cadastro.html" class="auth-acento">Cadastrar</a>
            <?php endif; ?>
        </div>
    </div>
</header>
<?php
if (isset($_SESSION['flash'])) {
    echo "<div class='flash mensagem-" . e($_SESSION['flash'][0]) . "'>" . e($_SESSION['flash'][1]) . "</div>";
    unset($_SESSION['flash']);
}

?>
<script src="acessibilidade.js?v=3"></script>