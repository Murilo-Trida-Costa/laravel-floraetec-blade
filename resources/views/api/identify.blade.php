{{-- Extendendo de layout --}}
@extends('layout')

{{-- Adicionando o titulo da página --}}
@section('title')
    Identificar
@endsection

{{-- Adicionando o CSS --}}
@section('style')
    <link rel="stylesheet" href="/css/identify.css">
@endsection

{{-- Adicionando o conteudo --}}
@section('conteudo')
    
<div class="container">
    
    @if(session('error'))
        <div class="alert-error">
            {{ session('error') }}
        </div>
    @endif

        <div class="card result-card">
            <h1>Planta Identificada!</h1>
            
            {{-- NOVA: Seção comparativa de imagens --}}
            <div class="images-comparison">
                <div class="image-box">
                    <h3>Sua Foto</h3>
                    <img id="user-submitted-image" src="" alt="Sua foto enviada" style="display: none;">
                </div>

                @if(isset($plant['species']['image']['url']['m']))
                    <div class="image-box">
                        <h3>Referência da API</h3>
                        <img src="{{ $plant['species']['image']['url']['m'] }}" alt="Imagem de referência da planta">
                    </div>
                @endif
            </div>

            <h2 class="species-name">{{ $plant['species']['scientificNameWithoutAuthor'] }}</h2>
            
            <p class="common-name">
                @if(isset($plant['species']['commonNames']) && count($plant['species']['commonNames']) > 0)
                    {{ implode(', ', $plant['species']['commonNames']) }}
                @else
                    Nome popular não disponível
                @endif
            </p>

            <div class="score">
                Precisão: {{ number_format($plant['score'] * 100, 2) }}%
            </div>

            {{-- Nova seção com a barra de progresso da precisão --}}
            <div class="score-container">
                <div class="score-text">
                    <span>Precisão do Resultado:</span>
                    <strong>{{ number_format($plant['score'] * 100, 2) }}%</strong>
                </div>
                <div class="progress-bar-bg">
                    {{-- O estilo inline define a largura da barra dinamicamente --}}
                    <div class="progress-bar-fill" style="width: {{ $plant['score'] * 100 }}%"></div>
                </div>
            </div>

            <a href="{{ route('plantas.home') }}" class="back-link" id="back-link">← Tentar outra imagem</a>
        </div>

</div>

{{-- Script para gerenciar as prévias de imagem via Frontend --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const imageInput = document.getElementById('image');
        const imagePreview = document.getElementById('image-preview');
        const previewContainer = document.getElementById('preview-container');
        const userSubmittedImage = document.getElementById('user-submitted-image');
        const backLink = document.getElementById('back-link');

        // 1. Evento para carregar a prévia assim que selecionar o arquivo
        if (imageInput) {
            imageInput.addEventListener('change', function () {
                const file = this.files[0];
                if (file) {
                    const reader = new FileReader();
                    
                    reader.onload = function (e) {
                        // Define o source da imagem de prévia
                        imagePreview.src = e.target.result;
                        previewContainer.style.display = 'block';
                        
                        // Salva no sessionStorage para persistir temporariamente na página de resultado
                        sessionStorage.setItem('lastUploadedPlant', e.target.result);
                    }
                    reader.readAsDataURL(file);
                }
            });
        }

        // 2. Se estiver na tela de resultado, recupera a imagem guardada do usuário
        if (userSubmittedImage) {
            const savedImage = sessionStorage.getItem('lastUploadedPlant');
            if (savedImage) {
                userSubmittedImage.src = savedImage;
                userSubmittedImage.style.display = 'block';
            }
        }

        // 3. Limpa o armazenamento local ao clicar para voltar
        if (backLink) {
            backLink.addEventListener('click', function() {
                sessionStorage.removeItem('lastUploadedPlant');
            });
        }
    });
</script>

@endsection