<div class="card">
    <div class="card-badge">{{$planta->estincao}}</div>
    
    <img src="{{asset('storage/' . $planta->imagem)}}" alt="{{$planta->nome}}" class="imagem-card">
    
    <div class="card-body">
        <h2 class="title-card">{{$planta->nome}}</h2>
        <p class="especie-card"><em>{{$planta->genero}} {{$planta->especie}}</em></p>
        
        <div class="taxonomia-container">
            <span class="taxonomia-tag">Família: {{$planta->familia}}</span>
            <span class="taxonomia-tag">Classe: {{$planta->classe}}</span>
        </div>

        <hr class="divisor">

        <div class="detalhes-grid">
            <p><strong>Origem:</strong> {{$planta->origem}}</p>
            <p><strong>Habitat:</strong> {{$planta->habitat}}</p>
            <p><strong>Época de Reprodução:</strong> {{$planta->epoca_reproducao}}</p>
            <p><strong>Poda:</strong> {{$planta->poda}}</p>
        </div>

        <hr class="divisor">

        <p class="texto-secundario"><strong>Plantas Companheiras:</strong> {{$planta->plantas_companheiras}}</p>
        
        @if($planta->curiosidade)
            <div class="curiosidade-box">
                <strong>💡 Curiosidade:</strong> {{Str::limit($planta->curiosidade, 90)}}
            </div>
        @endif
        
        <a href="{{route('plantas.show', $planta->id)}}" class="button-card">Ver detalhes completos</a>
    </div>
</div>