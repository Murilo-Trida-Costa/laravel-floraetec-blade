// =====================================================
// JOGO DA MEMÓRIA - PLANTAS
// =====================================================
// Este arquivo controla TODA a lógica do jogo:
// gerar cartas, embaralhar, virar, comparar pares,
// controlar nível e exibir vitória.
// =====================================================

document.addEventListener('DOMContentLoaded', function () {

    // ---------- Elementos da tela ----------
    const telaNiveis        = document.getElementById('tela-niveis');
    const painelJogo        = document.getElementById('painel-jogo');
    const tabuleiro          = document.getElementById('tabuleiro');
    const nivelAtualEl      = document.getElementById('nivel-atual');
    const contadorJogadasEl = document.getElementById('contador-jogadas');
    const contadorParesEl   = document.getElementById('contador-pares');
    const totalParesEl      = document.getElementById('total-pares');
    const mensagemVitoria   = document.getElementById('mensagem-vitoria');
    const jogadasFinaisEl   = document.getElementById('jogadas-finais');
    const btnReiniciar      = document.getElementById('btn-reiniciar');
    const btnTrocarNivel    = document.getElementById('btn-trocar-nivel');
    const botoesNivel       = document.querySelectorAll('.btn-nivel');

    // ---------- Configuração dos níveis ----------
    // Cada nível define quantos PARES de cartas existirão no tabuleiro.
    const CONFIG_NIVEIS = {
        1: { pares: 4, colunas: 4 },
        2: { pares: 6, colunas: 4 },
        3: { pares: 8, colunas: 4 },
    };

    // ---------- Estado do jogo (guardado em memória, não em banco) ----------
    let estado = {
        nivel: null,
        cartas: [],          // array com todas as cartas embaralhadas
        cartasViradas: [],   // cartas atualmente abertas (no máximo 2)
        paresEncontrados: 0,
        totalPares: 0,
        jogadas: 0,
        bloqueado: false,    // impede clique enquanto compara o par
    };

    // =====================================================
    // 1. EVENTOS DE SELEÇÃO DE NÍVEL
    // =====================================================
    botoesNivel.forEach(function (botao) {
        botao.addEventListener('click', function () {
            const nivel = parseInt(botao.dataset.nivel, 10);
            iniciarNivel(nivel);
        });
    });

    btnReiniciar.addEventListener('click', function () {
        iniciarNivel(estado.nivel);
    });

    btnTrocarNivel.addEventListener('click', function () {
        painelJogo.classList.add('escondido');
        telaNiveis.classList.remove('escondido');
    });

    // =====================================================
    // 2. INICIAR UM NÍVEL
    // =====================================================
    function iniciarNivel(nivel) {
        const config = CONFIG_NIVEIS[nivel];

        // Reseta o estado do jogo
        estado.nivel = nivel;
        estado.totalPares = config.pares;
        estado.paresEncontrados = 0;
        estado.jogadas = 0;
        estado.cartasViradas = [];
        estado.bloqueado = false;

        // Gera e embaralha as cartas para esse nível
        estado.cartas = embaralhar(gerarCartas(config.pares));

        // Atualiza textos da interface
        nivelAtualEl.textContent = nivel;
        contadorJogadasEl.textContent = estado.jogadas;
        contadorParesEl.textContent = estado.paresEncontrados;
        totalParesEl.textContent = estado.totalPares;

        // Esconde mensagem de vitória de uma partida anterior
        mensagemVitoria.classList.add('escondido');

        // Define quantas colunas o grid do tabuleiro vai ter
        tabuleiro.style.gridTemplateColumns = `repeat(${config.colunas}, 1fr)`;

        // Desenha as cartas na tela
        renderizarTabuleiro();

        // Troca de tela: some o seletor de nível, mostra o painel do jogo
        telaNiveis.classList.add('escondido');
        painelJogo.classList.remove('escondido');
    }

    // =====================================================
    // 3. GERAR AS CARTAS (imagem + nome para cada planta)
    // =====================================================
    function gerarCartas(qtdPares) {
        // Pega apenas a quantidade de plantas necessária para o nível
        const plantasDoNivel = PLANTAS.slice(0, qtdPares);

        let cartas = [];
        let idAtual = 0;

        plantasDoNivel.forEach(function (planta, indice) {
            // Carta do tipo "imagem"
            cartas.push({
                id: idAtual++,
                parId: indice,      // identifica a qual planta essa carta pertence
                tipo: 'imagem',
                valor: planta.imagem,
                nomePlanta: planta.nome,
            });

            // Carta do tipo "nome"
            cartas.push({
                id: idAtual++,
                parId: indice,
                tipo: 'nome',
                valor: planta.nome,
                nomePlanta: planta.nome,
            });
        });

        return cartas;
    }

    // =====================================================
    // 4. EMBARALHAR (algoritmo Fisher-Yates)
    // =====================================================
    function embaralhar(array) {
        const resultado = [...array];
        for (let i = resultado.length - 1; i > 0; i--) {
            const j = Math.floor(Math.random() * (i + 1));
            [resultado[i], resultado[j]] = [resultado[j], resultado[i]];
        }
        return resultado;
    }

    // =====================================================
    // 5. RENDERIZAR O TABULEIRO NA TELA
    // =====================================================
    function renderizarTabuleiro() {
        tabuleiro.innerHTML = ''; // limpa tabuleiro anterior

        estado.cartas.forEach(function (carta) {
            const elCarta = document.createElement('div');
            elCarta.classList.add('carta');
            elCarta.dataset.id = carta.id;

            // Conteúdo da frente da carta (o que aparece ao virar)
            let conteudoFrente = '';
            if (carta.tipo === 'imagem') {
                conteudoFrente = `<div class="carta-frente"><img src="${carta.valor}" alt="${carta.nomePlanta}"></div>`;
            } else {
                conteudoFrente = `<div class="carta-frente tipo-nome">${carta.valor}</div>`;
            }

            elCarta.innerHTML = `
                <div class="carta-interna">
                    <div class="carta-verso">🌱</div>
                    ${conteudoFrente}
                </div>
            `;

            elCarta.addEventListener('click', function () {
                aoClicarCarta(carta, elCarta);
            });

            tabuleiro.appendChild(elCarta);
        });
    }

    // =====================================================
    // 6. LÓGICA DE CLIQUE NA CARTA
    // =====================================================
    function aoClicarCarta(carta, elementoCarta) {
        // Bloqueia cliques enquanto duas cartas erradas estão sendo comparadas
        if (estado.bloqueado) return;

        // Impede virar uma carta já virada ou já confirmada como correta
        if (elementoCarta.classList.contains('virada') || elementoCarta.classList.contains('correta')) {
            return;
        }

        // Impede virar mais de 2 cartas ao mesmo tempo
        if (estado.cartasViradas.length === 2) return;

        // Vira a carta visualmente
        elementoCarta.classList.add('virada');

        // Guarda essa carta na lista de "cartas viradas atualmente"
        estado.cartasViradas.push({ carta, elemento: elementoCarta });

        // Se ainda não temos 2 cartas viradas, espera o próximo clique
        if (estado.cartasViradas.length < 2) return;

        // Quando chegamos a 2 cartas viradas, é hora de comparar
        estado.jogadas++;
        contadorJogadasEl.textContent = estado.jogadas;

        compararCartas();
    }

    // =====================================================
    // 7. COMPARAR AS DUAS CARTAS VIRADAS
    // =====================================================
    function compararCartas() {
        const [primeira, segunda] = estado.cartasViradas;

        const formamPar =
            primeira.carta.parId === segunda.carta.parId &&
            primeira.carta.tipo !== segunda.carta.tipo;

        if (formamPar) {
            // Par correto: marca as duas cartas como "corretas" e mantém abertas
            primeira.elemento.classList.add('correta');
            segunda.elemento.classList.add('correta');

            estado.paresEncontrados++;
            contadorParesEl.textContent = estado.paresEncontrados;

            estado.cartasViradas = [];

            verificarVitoria();
        } else {
            // Par errado: bloqueia novos cliques e desvira as duas após um tempo
            estado.bloqueado = true;

            setTimeout(function () {
                primeira.elemento.classList.remove('virada');
                segunda.elemento.classList.remove('virada');

                estado.cartasViradas = [];
                estado.bloqueado = false;
            }, 1000); // 1 segundo para o jogador memorizar antes de desvirar
        }
    }

    // =====================================================
    // 8. VERIFICAR SE O JOGADOR VENCEU O NÍVEL
    // =====================================================
    function verificarVitoria() {
        if (estado.paresEncontrados === estado.totalPares) {
            jogadasFinaisEl.textContent = estado.jogadas;
            mensagemVitoria.classList.remove('escondido');
        }
    }

});