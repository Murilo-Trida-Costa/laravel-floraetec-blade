{{-- Extendendo de layaut --}}
@extends('layout')

{{-- Adicioando o titulo da página --}}
@section('title')
    Galeria
@endsection

{{-- Adicionando o CSS --}}
@section('style')
    <link rel="stylesheet" href="/css/galeria.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
@endsection

{{-- Adicionando o conteudo --}}
@section('conteudo')

<div class="container my-5">
    <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-md-10 col-lg-8">
                
                {{-- Verifica se existem plantas cadastradas no banco --}}
                @if(isset($plantas) && $plantas->count() > 0)
                    
                    <div id="carouselPlantas" class="carousel slide carousel-custom shadow" data-bs-ride="carousel">
                        
                        <div class="carousel-indicators">
                            @foreach($plantas as $index => $planta)
                                <button type="button" 
                                        data-bs-target="#carouselPlantas" 
                                        data-bs-slide-to="{{ $index }}" 
                                        class="{{ $index == 0 ? 'active' : '' }}" 
                                        aria-current="{{ $index == 0 ? 'true' : 'false' }}" 
                                        aria-label="Slide {{ $index + 1 }}">
                                </button>
                            @endforeach
                        </div>
    
                        <div class="carousel-inner">
                            @foreach($plantas as $index => $planta)
                                <div class="carousel-item {{ $index == 0 ? 'active' : '' }}">
                                    
                                    {{-- Carrega a imagem salva no banco (pasta storage/app/public/) --}}
                                    <img src="{{ asset('storage/' . $planta->imagem) }}" class="d-block w-100" alt="Foto da planta {{ $planta->nome }}">
                                    
                                    {{-- Legenda com informações da planta sobreposta à imagem --}}
                                    <div class="carousel-caption d-none d-md-block">
                                        <h5 class="fw-bold">{{ $planta->nome }}</h5>
                                        <p class="fst-italic mb-1">Espécie: {{ $planta->especie }}</p>
                                        @if($planta->curiosidade)
                                            <small class="d-block text-truncate">"{{ $planta->curiosidade }}"</small>
                                        @endif
                                    </div>
    
                                </div>
                            @endforeach
                        </div>
    
                        <button class="carousel-control-prev" type="button" data-bs-target="#carouselPlantas" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Anterior</span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#carouselPlantas" data-bs-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Próximo</span>
                        </button>
    
                    </div>
                    @else
                    {{-- Caso nenhuma planta tenha sido cadastrada ainda --}}
                    <div class="alert alert-leaf text-center shadow-sm" role="alert">
                        <i class="bi bi-tree"></i> Nenhuma planta cadastrada na galeria no momento.
                    </div>
                @endif
    
            </div>
        </div>
    </div>
    

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
@endsection