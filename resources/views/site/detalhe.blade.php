{{-- Extendendo de layaut --}}
@extends('layout')

{{-- Adicioando o titulo da página --}}
@section('title')
    {{-- Exibe o nome da planta de titulo --}}
    {{$planta->nome}}
@endsection

{{-- Adicionando o CSS --}}
@section('style')
    <link rel="stylesheet" href="/css/detalhe.css">
@endsection

{{-- Adicionando o conteudo --}}
@section('conteudo')

<main class="container">
    <header class="planta-header">
        <div class="planta-imagem">
            <img src="{{ $planta->imagem ? asset('storage/' . $planta->imagem) : asset('images/default-plant.jpg') }}" alt="Foto de {{ $planta->nome }}">
            
            @if($planta->estincao === 'Sim' || $planta->estincao === 'Ameaçada')
                <span class="badge badge-perigo">Risco de Extinção</span>
            @endif
        </div>

        <div class="planta-titulo-dados">
            <h1>{{ $planta->nome }}</h1>
            <p class="especie-nome"><em>{{ $planta->genero }} {{ $planta->especie }}</em></p>

            <div class="taxonomia-box">
                <h3><i class="fa-solid fa-dna"></i> Classificação Científica</h3>
                <table class="taxonomia-table">
                    <tr>
                        <td><strong>Reino:</strong> {{ $planta->reino }}</td>
                        <td><strong>Filo:</strong> {{ $planta->filo }}</td>
                    </tr>
                    <tr>
                        <td><strong>Classe:</strong> {{ $planta->classe }}</td>
                        <td><strong>Ordem:</strong> {{ $planta->ordem }}</td>
                    </tr>
                    <tr>
                        <td><strong>Família:</strong> {{ $planta->familia }}</td>
                        <td><strong>Gênero:</strong> {{ $planta->genero }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </header>

    <section class="planta-info-grid">
        
        <div class="card-info">
            <h3><i class="fa-solid fa-earth-americas"></i> Origem e Habitat</h3>
            <p><strong>Origem:</strong> {!! nl2br(e($planta->origem)) !!}</p>
            <p><strong>Habitat Natural:</strong> {!! nl2br(e($planta->habitat)) !!}</p>
        </div>

        <div class="card-info">
            <h3><i class="fa-solid fa-seedling"></i> Cultivo e Cuidados</h3>
            <p><strong>Época de Reprodução:</strong> {{ $planta->epoca_reproducao }}</p>
            <p><strong>Necessidade de Poda:</strong> {{ $planta->poda }}</p>
            <p><strong>Plantas Companheiras:</strong></p>
            <p class="texto-secundario">{!! nl2br(e($planta->plantas_companheiras)) !!}</p>
        </div>

        <div class="card-info-duplo">
            <div class="coluna-beneficios">
                <h3 class="texto-sucesso"><i class="fa-solid fa-circle-check"></i> Benefícios</h3>
                <p>{!! nl2br(e($planta->benificios)) !!}</p> </div>
            <div class="coluna-maleficios">
                <h3 class="texto-perigo"><i class="fa-solid fa-triangle-exclamation"></i> Malefícios / Cuidados</h3>
                <p>{!! nl2br(e($planta->maleficios)) !!}</p>
            </div>
        </div>

    </section>

    @if($planta->curiosidade)
        <footer class="planta-curiosidade">
            <h3><i class="fa-solid fa-lightbulb"></i> Você sabia?</h3>
            <p>{!! nl2br(e($planta->curiosidade)) !!}</p>
        </footer>
    @endif

    <div class="div-buttons">
        <form action="{{route('plantas.destroy', $planta->id)}}" method="post">
            @csrf
            {{-- Adicionando o metodo da requisição --}}
            @method('delete')

            <button type="submit">Delete</button>
        </form>

        <form action="{{route('plantas.edit', $planta->id)}}" method="get">
            <button type="submit">Alterar</button>
        </form>
    </div>

</main>

@endsection