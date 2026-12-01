(function () {
    function carregarVLibras() {
        if (document.querySelector('[vw].enabled')) return;

        const widget = document.createElement('div');
        widget.setAttribute('vw', '');
        widget.className = 'enabled';
        widget.innerHTML = `
            <div vw-access-button class="active"></div>
            <div vw-plugin-wrapper>
                <div class="vw-plugin-top-wrapper"></div>
            </div>
        `;
        document.body.appendChild(widget);

        const script = document.createElement('script');
        script.src = 'https://vlibras.gov.br/app/vlibras-plugin.js';
        script.onload = function () {
            if (window.VLibras) {
                new window.VLibras.Widget('https://vlibras.gov.br/app');
            } else {
                console.error('VLibras carregou sem disponibilizar o widget.');
            }
        };
        script.onerror = function () {
            console.error('Não foi possível carregar o widget VLibras.');
        };
        document.body.appendChild(script);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', carregarVLibras, { once: true });
    } else {
        carregarVLibras();
    }
})();
