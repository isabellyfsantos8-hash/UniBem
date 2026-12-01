(function () {
  const paginaAtual = (window.location.pathname.split('/').pop() || 'index.html').toLowerCase();

  const links = [
    { texto: 'Início', href: 'index.html', aliases: ['index.html', 'home.html', ''] },
    { texto: 'Doações', href: 'doacoes.php', aliases: ['doacoes.php', 'produtos.html', 'novo_produto.php'] },
    { texto: 'Doar via PIX', href: 'pix.html', aliases: ['pix.html'] },
    { texto: 'Localizar', href: 'localizacao.html', aliases: ['localizacao.html', 'acompanhar_entrega.html'] },
    { texto: 'Seja UniBem', href: 'seja_unibem.html', aliases: ['seja_unibem.html', 'cadastro_parceiro.html'] },
    { texto: 'Sobre nós', href: 'sobre.html', aliases: ['sobre.html', 'fale_conosco.html'] }
  ];

  const navHtml = links
    .map(item => {
      const ativo = item.aliases.includes(paginaAtual) ? ' class="active"' : '';
      return `<a href="${item.href}"${ativo}>${item.texto}</a>`;
    })
    .join('');

  const headerHtml = `
    <header class="topbar">
      <div class="topbar-inner">
        <a class="brand" href="index.html">
          <div>
            <strong>Uni<span>Bem</span></strong>
            <small>Juntos, o bem se multiplica.</small>
          </div>
        </a>

        <nav class="main-nav" aria-label="Navegação principal">
          ${navHtml}
        </nav>

        <div class="user-area">
          <button class="icon-button" id="btnNotificacao" type="button" aria-label="Notificações" onclick="window.location.href='acompanhar_entrega.html'">
            ♡<span class="notification"></span>
          </button>
          <a class="user" id="topbarUserLink" href="painel.php" title="Perfil do usuário">
            <div class="avatar" id="topbarAvatar">MS</div>
            <div>
              <small>Olá,</small>
              <strong id="topbarUserName">Maria Silva</strong>
            </div>
            <span class="chevron">▾</span>
          </a>
        </div>
      </div>
    </header>
  `;

  // Substitui qualquer <header class="topbar"> existente ou insere no topo da página
  const headerExistente = document.querySelector('header.topbar');
  if (headerExistente) {
    headerExistente.outerHTML = headerHtml;
  } else {
    const container = document.querySelector('.page') || document.body;
    container.insertAdjacentHTML('afterbegin', headerHtml);
  }

  // Se houver sessão ativa no PHP, atualiza automaticamente nome e iniciais
  fetch('sessao.php')
    .then(r => r.json())
    .then(data => {
      if (data && data.logado && data.nome) {
        const partes = data.nome.trim().split(/\s+/);
        const iniciais = (partes[0][0] + (partes[1] ? partes[1][0] : '')).toUpperCase();
        document.getElementById('topbarAvatar').textContent = iniciais;
        document.getElementById('topbarUserName').textContent = data.nome;
      }
    })
    .catch(() => {});
})();