{{-- Extendendo de layaut --}}
@extends('layout')

{{-- Adicioando o titulo da página --}}
@section('title')
    Home
@endsection

{{-- Adicionando o CSS --}}
@section('style')
    <link rel="stylesheet" href="/css/home.css">
    <link rel="stylesheet" href="/css/notice.css">
@endsection

{{-- Adicionando o conteudo --}}
@section('conteudo')
    
    {{-- Verificando se a session temporarioa foi criada --}}
    {{-- Quando de utiliza o with, ele cria uma sessão temporaria, que será excluida logo depois que a página carregar --}}
    @session('notice')
        
        {{-- Adicionando o componente notice e passando duas variáveis --}}
        @component('components/notice', ['menssagem' => session('notice'), 'nome' => session('nome')])
            
        @endcomponent

    @endsession

    <div class="search-container">
        <form action="{{route('search')}}" method="get" class="search-form">
            <input type="text" name="nome" placeholder="Pesquise pelo nome da planta" class="search-input">
            <button type="submit" class="search-button">Enviar</button>
        </form>
    </div>

    <div class="container">
        {{-- Verifica se tem plantas cadastradas --}}
        @if ($plantas->isNotEmpty())

            {{-- Adicionando os card --}}
            @foreach ($plantas as $planta)
                {{-- Chamando o meu card e passando os dados --}}
                @component('components/card', ['planta' => $planta])
                    
                @endcomponent
            @endforeach 
            
        @else
            {{-- Recado caso não exite nenhuma planta Cadastrada --}}
            <div class="notice-null">
                <h1 class="icon"> ⚠️​ </h1>
                <h1 class="title-null"> Planta não encontrada! </h1>
                <p class="text-null">Não existe nenhuma planta cadastrada ou não existe nenhuma planta com esse nome!</p>
            </div>
        @endif
    </div>

@endsection