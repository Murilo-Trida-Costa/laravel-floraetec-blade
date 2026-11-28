{{-- Avisos que serão exibidos no home --}}
@switch($menssagem)
    @case("Cadastrar")
        {{-- Notice de Cadastro --}}
        <div class="notice-base notice-cadastrar">
            <h1 class="title-notice">{{$nome}} criada com Sucesso!</h1>
            <p class="text-notice">O novo registro já está disponível no sistema.</p>
        </div>
        @break

    @case("Alterar")
        {{-- Notice de alterar --}}
        <div class="notice-base notice-alterar">
            <h1 class="title-notice">{{$nome}} alterada com Sucesso!</h1>
            <p class="text-notice">As modificações foram salvas corretamente.</p>
        </div>
        @break

    @case("Deletar")
        {{-- Notice de deletar --}}
        <div class="notice-base notice-deletar">
            <h1 class="title-notice">{{$nome}} deletada com Sucesso!</h1>
            <p class="text-notice">O registro foi removido permanentemente.</p>
        </div>
        @break
@endswitch