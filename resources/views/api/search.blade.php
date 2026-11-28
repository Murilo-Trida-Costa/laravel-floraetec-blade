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
    
        <div class="card">
            <h1>Descubra qual é a planta</h1>
            <form action="{{ route('plantas.identify') }}" method="POST" enctype="multipart/form-data" id="identify-form">
                @csrf
                <div class="form-group">
                    <label for="image">Selecione uma imagem da planta:</label>
                    <input type="file" name="image" id="image" accept="image/*" required>
                </div>

                {{-- NOVA: Área de prévia da foto selecionada --}}
                <div id="preview-container" class="preview-container" style="display: none;">
                    <p>Imagem selecionada:</p>
                    <img id="image-preview" src="" alt="Prévia da planta selecionada">
                </div>

                <button type="submit" class="btn">Identificar Planta</button>
            </form>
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