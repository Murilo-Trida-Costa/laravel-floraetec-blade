{{-- Extendendo de layaut --}}
@extends('layout')

{{-- Adicioando o titulo da página --}}
@section('title')
    Cadastro
@endsection

{{-- Adicionando o CSS --}}
@section('style')
    <link rel="stylesheet" href="/css/create.css">
@endsection

{{-- Adicionando o conteudo --}}
@section('conteudo')

    <div class="form-container">
        <h2>Cadastrar Nova Planta</h2>
        
        {{-- Altere o 'action' para a rota correta do seu Controller, ex: route('plantas.store') --}}
        <form action="{{route('plantas.store')}}" method="POST" enctype="multipart/form-data">
            @csrf <div class="form-grid">
                {{-- Campos curtos (Strings) --}}
                <div class="form-group">
                    <label for="nome">Nome</label>
                    <input type="text" name="nome" id="nome" required>
                </div>

                <div class="form-group">
                    <label for="reino">Reino</label>
                    <input type="text" name="reino" id="reino">
                </div>

                <div class="form-group">
                    <label for="filo">Filo</label>
                    <input type="text" name="filo" id="filo">
                </div>

                <div class="form-group">
                    <label for="classe">Classe</label>
                    <input type="text" name="classe" id="classe">
                </div>

                <div class="form-group">
                    <label for="ordem">Ordem</label>
                    <input type="text" name="ordem" id="ordem">
                </div>

                <div class="form-group">
                    <label for="familia">Família</label>
                    <input type="text" name="familia" id="familia">
                </div>

                <div class="form-group">
                    <label for="genero">Gênero</label>
                    <input type="text" name="genero" id="genero">
                </div>

                <div class="form-group">
                    <label for="especie">Espécie</label>
                    <input type="text" name="especie" id="especie">
                </div>

                <div class="form-group">
                    <label for="epoca_reproducao">Época de Reprodução</label>
                    <input type="text" name="epoca_reproducao" id="epoca_reproducao">
                </div>

                <div class="form-group">
                    <label for="poda">Poda</label>
                    <input type="text" name="poda" id="poda">
                </div>

                <div class="form-group">
                    <label for="estincao">Risco de Extinção</label>
                    <input type="text" name="estincao" id="estincao">
                </div>

                {{-- Campos de arquivo --}}
                <div class="form-group">
                    <label for="imagem">Imagem da Planta</label>
                    <input type="file" name="imagem" id="imagem" accept="image/*" required>
                </div>

                {{-- Campos longos (Text) - Ocuparão a largura total --}}
                <div class="form-group full-width">
                    <label for="origem">Origem</label>
                    <textarea name="origem" id="origem" rows="2"></textarea>
                </div>

                <div class="form-group full-width">
                    <label for="habitat">Habitat</label>
                    <textarea name="habitat" id="habitat" rows="2"></textarea>
                </div>

                <div class="form-group full-width">
                    <label for="benificios">Benefícios</label>
                    <textarea name="benificios" id="benificios" rows="3"></textarea>
                </div>

                <div class="form-group full-width">
                    <label for="maleficios">Malefícios</label>
                    <textarea name="maleficios" id="maleficios" rows="3"></textarea>
                </div>

                <div class="form-group full-width">
                    <label for="plantas_companheiras">Plantas Companheiras</label>
                    <textarea name="plantas_companheiras" id="plantas_companheiras" rows="2"></textarea>
                </div>

                <div class="form-group full-width">
                    <label for="curiosidade">Curiosidades</label>
                    <textarea name="curiosidade" id="curiosidade" rows="3"></textarea>
                </div>
            </div>

            <button type="submit" class="btn-submit">Cadastrar Planta</button>
        </form>
    </div>

@endsection