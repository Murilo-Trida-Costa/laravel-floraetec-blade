<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    {{-- Local para mudar o texto --}}
    <title>@yield('title')</title>
    <link rel="stylesheet" href="/css/app.css">

    {{-- Local para adicionar o CSS --}}
    @yield('style')
</head>
<body>
    {{-- Local onde será adicionada as plantas --}}
    <nav class="nav">
        <h1 class="title">Projeto FloraETEC</h1>
        <a href="{{route('index')}}" class="home">Home</a>
        <a href="{{route('plantas.create')}}" class="cadastrar">Cadastrar</a>
        <a href="{{route('plantas.galeria')}}" class="cadastrar">Galeria</a>
        <a href="{{route('plantas.home')}}" class="cadastrar">Identificar</a>
        <a href="{{route('plantas.game')}}" class="cadastrar">Jogo</a>
    </nav>

    @yield('conteudo')
</body>
<footer class="footer">
        <div class="footer-content">

            <div class="footer-column">
                <h3>💻 Desenvolvedores</h3>
                <p>Lavinia</p>
                <p>Leticia</p>
                <p>Lucas</p>
                <p>Matias </p>
                <p>Miguel F. <p>
                <p>Murilo T. <p>
                <p>Pablo </p>
            </div>

            <div class="footer-column">
                <h3>📚 Pesquisadores</h3>
                <p>Guilherme </p>
                <p>Henry </p>
                <p>Lavinia</p>
                <p>Lucas </p>
                <p>Sarah </p>
                <p>Vitória </p>
            </div>

            <div class="footer-column">
                <h3>👨‍🏫 Professores Orientadores</h3>
                <p>Professora Taline</p>
                <p>Professor Fernando</p>
            </div>

        </div>

        <div class="footer-bottom">
            © {{ date('Y') }} Sistema de Gerenciamento de Plantas
        </div>
    </footer>

</html>