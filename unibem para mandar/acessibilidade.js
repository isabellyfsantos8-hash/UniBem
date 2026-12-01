(function () {
    // 1. Injeta o CSS de Alto Contraste, Tamanho de Fonte e Botões Flutuantes
    const style = document.createElement('style');
    style.innerHTML = `
        body.alto-contraste {
            background-color: #1E1819 !important;
            color: #F8F5F2 !important;
        }
        body.alto-contraste header,
        body.alto-contraste footer,
        body.alto-contraste main,
        body.alto-contraste section,
        body.alto-contraste article,
        body.alto-contraste div:not(#painel-acessibilidade-visual):not([vw]):not([vw] *),
        body.alto-contraste form,
        body.alto-contraste input,
        body.alto-contraste select,
        body.alto-contraste textarea {
            background-color: #2A2224 !important;
            color: #F8F5F2 !important;
            border-color: #5A474A !important;
        }
        body.alto-contraste h1,
        body.alto-contraste h2,
        body.alto-contraste h3,
        body.alto-contraste h4,
        body.alto-contraste strong,
        body.alto-contraste b {
            color: #FFFFFF !important;
        }
        body.alto-contraste p,
        body.alto-contraste span,
        body.alto-contraste small,
        body.alto-contraste label,
        body.alto-contraste li {
            color: #E2D9DB !important;
        }
        body.alto-contraste a,
        body.alto-contraste button:not(#btn-audio-global):not(#btn-visual-global) {
            background-color: #382C2F !important;
            color: #FFD56B !important;
            border-color: #FFD56B !important;
        }
        body.alto-contraste a:hover,
        body.alto-contraste button:not(#btn-audio-global):not(#btn-visual-global):hover {
            background-color: #F27405 !important;
            color: #FFFFFF !important;
            border-color: #F27405 !important;
        }
        .fonte-grande { font-size: 115% !important; }
        .fonte-extra-grande { font-size: 128% !important; }

        /* Barra flutuante de acessibilidade */
        #barra-acessibilidade-flutuante {
            position: fixed;
            top: 92px;
            right: 18px;
            display: flex;
            flex-direction: column;
            gap: 10px;
            z-index: 9998;
            align-items: center;
        }
        .btn-acess-circle {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background-color: #5C1E28;
            color: #FFFFFF;
            border: 2px solid #FFFFFF;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.22);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            cursor: pointer;
            transition: transform 0.2s, background-color 0.2s;
        }
        .btn-acess-circle:hover {
            background-color: #71313A;
            transform: scale(1.06);
        }
        .btn-acess-circle.ativo-som {
            background-color: #F27405 !important;
            box-shadow: 0 0 0 4px rgba(242, 116, 5, 0.35);
        }

        /* Painel Visual */
        #painel-acessibilidade-visual {
            position: fixed;
            top: 92px;
            right: 78px;
            width: 265px;
            background: #FFFFFF;
            border: 2px solid #A96D70;
            border-radius: 20px;
            padding: 16px;
            box-shadow: 0 14px 32px rgba(0, 0, 0, 0.18);
            z-index: 9999;
            display: none;
            flex-direction: column;
            gap: 8px;
            font-family: 'Inter', sans-serif;
        }
        #painel-acessibilidade-visual.aberto {
            display: flex;
        }
        .painel-acess-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-bottom: 8px;
            border-bottom: 1px solid #E7DDDB;
            font-size: 12px;
            font-weight: 800;
            color: #5C1E28;
            text-transform: uppercase;
        }
        .btn-acess-item {
            width: 100%;
            padding: 10px 12px;
            border-radius: 12px;
            border: 1px solid #F2DCC2;
            background: #FFF8F1;
            color: #5C1E28;
            font-size: 12px;
            font-weight: 700;
            display: flex;
            justify-content: space-between;
            align-items: center;
            cursor: pointer;
            transition: background 0.2s;
        }
        .btn-acess-item:hover {
            background: #F2DCC2;
        }
        .btn-acess-contraste {
            background: #5C1E28;
            color: #FFFFFF;
            border-color: #5C1E28;
        }
        .btn-acess-contraste:hover {
            background: #71313A;
        }
    `;
    document.head.appendChild(style);

    // 2. Cria os elementos visuais assim que o DOM carregar
    document.addEventListener('DOMContentLoaded', function () {
        const container = document.createElement('div');
        container.innerHTML = `
            <div id="barra-acessibilidade-flutuante">
                <button type="button" id="btn-audio-global" class="btn-acess-circle" title="Ouvir conteúdo da página" aria-label="Ouvir conteúdo da página">🔊</button>
                <button type="button" id="btn-visual-global" class="btn-acess-circle" title="Acessibilidade Visual (Contraste e Fonte)" aria-label="Opções de acessibilidade visual">👁</button>
            </div>

            <div id="painel-acessibilidade-visual">
                <div class="painel-acess-header">
                    <span>👁 Acessibilidade</span>
                    <button type="button" id="fechar-painel-acess" style="background:none;border:none;font-size:18px;cursor:pointer;color:#75686A;">×</button>
                </div>
                <button type="button" id="acess-fonte-mais" class="btn-acess-item"><span>Aumentar Texto</span><strong>A+</strong></button>
                <button type="button" id="acess-fonte-menos" class="btn-acess-item"><span>Diminuir Texto</span><strong>A−</strong></button>
                <button type="button" id="acess-fonte-reset" class="btn-acess-item" style="background:#F5F5F4;border-color:#E7DDDB;justify-content:center;">Tamanho Padrão</button>
                <button type="button" id="acess-hover-voz" class="btn-acess-item"><span>Leitura ao Passar Mouse</span><small id="status-hover-voz">Off</small></button>
                <button type="button" id="acess-alto-contraste" class="btn-acess-item btn-acess-contraste"><span>Alto Contraste</span><span>◐</span></button>
            </div>

        `;
        document.body.appendChild(container);

        const librasScript = document.createElement('script');
        librasScript.src = 'libras.js';
        document.body.appendChild(librasScript);

        // Restaura preferências salvas (Alto Contraste e Tamanho da Fonte)
        if (localStorage.getItem('unibem_contraste') === '1') {
            document.body.classList.add('alto-contraste');
        }
        let nivelFonte = parseInt(localStorage.getItem('unibem_fonte') || '0', 10);
        if (!Number.isInteger(nivelFonte)) nivelFonte = 0;
        nivelFonte = Math.max(0, Math.min(2, nivelFonte));
        aplicarClasseFonte(nivelFonte);

        // Eventos dos botões
        const painel = document.getElementById('painel-acessibilidade-visual');
        document.getElementById('btn-visual-global').onclick = () => painel.classList.toggle('aberto');
        document.getElementById('fechar-painel-acess').onclick = () => painel.classList.remove('aberto');

        document.getElementById('acess-alto-contraste').onclick = () => {
            document.body.classList.toggle('alto-contraste');
            localStorage.setItem('unibem_contraste', document.body.classList.contains('alto-contraste') ? '1' : '0');
        };

        document.getElementById('acess-fonte-mais').onclick = () => {
            nivelFonte = Math.min(2, nivelFonte + 1);
            aplicarClasseFonte(nivelFonte);
            localStorage.setItem('unibem_fonte', String(nivelFonte));
        };

        document.getElementById('acess-fonte-menos').onclick = () => {
            nivelFonte = Math.max(0, nivelFonte - 1);
            aplicarClasseFonte(nivelFonte);
            localStorage.setItem('unibem_fonte', String(nivelFonte));
        };

        document.getElementById('acess-fonte-reset').onclick = () => {
            nivelFonte = 0;
            aplicarClasseFonte(nivelFonte);
            localStorage.setItem('unibem_fonte', '0');
        };

        function aplicarClasseFonte(nivel) {
            document.body.classList.remove('fonte-grande', 'fonte-extra-grande');
            if (nivel === 1) document.body.classList.add('fonte-grande');
            if (nivel >= 2) document.body.classList.add('fonte-extra-grande');
        }

        const botaoAudio = document.getElementById('btn-audio-global');
        const botaoHover = document.getElementById('acess-hover-voz');
        const statusHover = document.getElementById('status-hover-voz');
        let leituraHoverAtiva = false;

        function lerTexto(texto) {
            if (!('speechSynthesis' in window) || !texto) return;
            window.speechSynthesis.cancel();
            window.speechSynthesis.speak(new SpeechSynthesisUtterance(texto.slice(0, 500)));
        }

        botaoAudio.onclick = () => {
            if (!('speechSynthesis' in window)) return;
            if (window.speechSynthesis.speaking) {
                window.speechSynthesis.cancel();
                botaoAudio.classList.remove('ativo-som');
            } else {
                lerTexto(document.body.innerText);
                botaoAudio.classList.add('ativo-som');
            }
        };

        botaoHover.onclick = () => {
            leituraHoverAtiva = !leituraHoverAtiva;
            statusHover.textContent = leituraHoverAtiva ? 'On' : 'Off';
            botaoHover.setAttribute('aria-pressed', String(leituraHoverAtiva));
        };

        document.addEventListener('mouseover', event => {
            if (!leituraHoverAtiva || !('speechSynthesis' in window)) return;
            const alvo = event.target instanceof Element ? event.target : null;
            const texto = alvo && (alvo.getAttribute('aria-label') || alvo.textContent.trim());
            if (texto) lerTexto(texto);
        });

        document.addEventListener('keydown', event => {
            if (event.key === 'Escape') painel.classList.remove('aberto');
        });
    });
})();