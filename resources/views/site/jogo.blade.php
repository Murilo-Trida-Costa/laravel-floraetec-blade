<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jogo da Memória - Plantas</title>
    <link rel="stylesheet" href="{{ asset('css/jogo-memoria.css') }}">
</head>
<body>

    <div class="container-jogo">

        <h1>🌿 Jogo da Memória das Plantas</h1>

        <!-- Seletor de nível -->
        <div id="tela-niveis" class="tela-niveis">
            <h2>Escolha o nível:</h2>
            <div class="botoes-nivel">
                <button class="btn-nivel" data-nivel="1">Nível 1 — 4 pares</button>
                <button class="btn-nivel" data-nivel="2">Nível 2 — 6 pares</button>
                <button class="btn-nivel" data-nivel="3">Nível 3 — 8 pares</button>
            </div>
        </div>

        <!-- Painel de informações do jogo (some até escolher o nível) -->
        <div id="painel-jogo" class="painel-jogo escondido">
            <div class="info-jogo">
                <span>Nível: <strong id="nivel-atual">-</strong></span>
                <span>Jogadas: <strong id="contador-jogadas">0</strong></span>
                <span>Pares encontrados: <strong id="contador-pares">0</strong> / <strong id="total-pares">0</strong></span>
                <button id="btn-reiniciar" class="btn-reiniciar">Reiniciar</button>
                <button id="btn-trocar-nivel" class="btn-trocar-nivel">Trocar nível</button>
            </div>

            <!-- Tabuleiro onde as cartas serão geradas via JavaScript -->
            <div id="tabuleiro" class="tabuleiro"></div>

            <!-- Mensagem de vitória -->
            <div id="mensagem-vitoria" class="mensagem-vitoria escondido">
                🎉 Parabéns! Você completou o nível em <span id="jogadas-finais">0</span> jogadas!
            </div>
        </div>

    </div>

    <!--
        Passamos os dados das plantas do PHP/Blade para o JavaScript
        através de uma variável global. Isso evita ter que reescrever
        os caminhos das imagens dentro do arquivo .js.
    -->
    <script>
        // const PLANTAS = [
        //     { nome: "Azedinha", imagem: "{{ asset('storage/image/azedinha.png') }}" },
        //     { nome: "Barba de Falcão", imagem: "{{ asset('storage/image/barba_de_falcao.png') }}" },
        //     { nome: "Brilhantina", imagem: "{{ asset('storage/image/brilhantina.png') }}" },
        //     { nome: "Capim Estrela Amarela", imagem: "{{ asset('storage/image/capim_estrela_amarela.png') }}" },
        //     { nome: "Cravo do Mato", imagem: "{{ asset('storage/image/cravo_do_mato.png') }}" },
        //     { nome: "Croton", imagem: "{{ asset('storage/image/croton.png') }}" },
        //     { nome: "Erva Cinderela", imagem: "{{ asset('storage/image/erva_cinderela.png') }}" },
        //     { nome: "Fazendeiro", imagem: "{{ asset('storage/image/fazendeiro.png') }}" },
        // ];

        const PLANTAS = [
    { nome: "Azedinha", imagem: "{{ asset('storage/image/azedinha.png') }}" },
    { nome: "Barba de Falcão", imagem: "{{ asset('storage/image/barba_de_falcao.png') }}" },
    { nome: "Brilhantina", imagem: "{{ asset('storage/image/brilhantina.png') }}" },
    { nome: "Capim Estrela Amarela", imagem: "{{ asset('storage/image/capin_estrela_amarela.png') }}" },
    { nome: "Cravo do Mato", imagem: "{{ asset('storage/image/cravo_do_mato.png') }}" },
    { nome: "Croton", imagem: "{{ asset('storage/image/cropton.png') }}" },
    { nome: "Erva Cinderela", imagem: "{{ asset('storage/image/erva_cinderella.png') }}" },
    { nome: "Fazendeiro", imagem: "{{ asset('storage/image/fazendeiro.png') }}" },
    { nome: "Ipê Amarelo Miúdo", imagem: "{{ asset('storage/image/ipe_amarelo_miudo.png') }}" },
    { nome: "Jerivá", imagem: "{{ asset('storage/image/jeriva.png') }}" },
    { nome: "Leucena", imagem: "{{ asset('storage/image/leucena.png') }}" },
    { nome: "Mãe de Milhares", imagem: "{{ asset('storage/image/mae_de_milhares.png') }}" },
    { nome: "Manacá do Jardim", imagem: "{{ asset('storage/image/manaca_do_jardim.png') }}" },
    { nome: "Maria Pretinha", imagem: "{{ asset('storage/image/maria_pretinha.png') }}" },
    { nome: "Mini Rosa", imagem: "{{ asset('storage/image/mini_rosa.png') }}" },
    { nome: "Pega-Pega", imagem: "{{ asset('storage/image/pega_pega.png') }}" },
    { nome: "Peperômia", imagem: "{{ asset('storage/image/peperomia.png') }}" },
    { nome: "Rabo de Gato", imagem: "{{ asset('storage/image/rabo_de_gato.png') }}" },
    { nome: "Rosa", imagem: "{{ asset('storage/image/rosa.png') }}" },
    { nome: "Tinhorão", imagem: "{{ asset('storage/image/tinhorao.png') }}" },
];
    </script>

    <script src="{{ asset('js/jogo-memoria.js') }}"></script>

</body>
</html>