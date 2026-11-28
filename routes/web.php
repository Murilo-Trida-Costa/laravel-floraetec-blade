<?php

use App\Http\Controllers\ApiController;
use Illuminate\Support\Facades\Route;
use App\Http\controllers\PlantasController;

// Rotas
// GET / | Exibe todas as plantas
// GET /{name} | pesquisa as plantas pelo nome
// GET /plantas/{id} | Pega uma planta expecifica
// GET /plantas/create | chama a tela para criar a planta
// POST /plantas/create | Cria a planta
// GET /plantas/edit/{id} | Exibe a planta para alterar
// PUT /plantas/edit/{id} | Atuializa a página
// DELETE /plantas/delete/{id} | Deleta a planta
// GET /galeria | Exibe a galeria das 
// GET /planta/identificar | carrega a tela da planta
// POST /planta/identificar | Para a API das plantas
// GET /plantas/game

// GET / | Exibe todas as plantas
Route::get('/', [PlantasController::class, 'index'])->name('index');

// GET /search} | pesquisa as plantas pelo nome
Route::get('/search', [PlantasController::class, 'search'])->name('search')->middleware('SearchPlanta');

//Criando o grupo de rotas | Aplica a todas as rotas /plantas
Route::prefix('/plantas')->group(function () {
    
    // GET /plantas/{id} | Pega uma planta expecifica | Adicionando o filtro de requisição
    Route::get('/show/{id}', [PlantasController::class, 'show'])->name('plantas.show')->middleware('ExistePlanta'); 

    // GET /plantas/create | chama a tela para criar a planta
    Route::get('/create', [PlantasController::class, 'create'])->name('plantas.create');

    // POST /plantas/create | Cria a planta
    Route::post('/create', [PlantasController::class, 'store'])->name('plantas.store');

    // GET /plantas/edit/{id} | Exibe a planta para alterar | Adicionando o filtro de requisição
    Route::get('/edit/{id}', [PlantasController::class, 'edit'])->name('plantas.edit')->middleware('ExistePlanta');

    // PUT /plantas/edit/{id} | Atuializa a página | Adicionando o filtro de requisição
    Route::put('/edit/{id}', [PlantasController::class, 'update'])->name('plantas.update')->middleware('ExistePlanta');

    // DELETE /plantas/delete/{id} | Deleta a planta | Adicionando o filtro de requisição
    Route::delete('/delete/{id}', [PlantasController::class, 'destroy'])->name('plantas.destroy')->middleware('ExistePlanta');

    // GET /galeria | Exibe a galeria das plantas
    Route::get('/galeria', [PlantasController::class, 'galeria'])->name('plantas.galeria');

    // GET /planta/identificar | carrega a tela da planta
    Route::get('/identificar', [ApiController::class, 'index'])->name('plantas.home');

    // POST /planta/identificar | Para a API das plantas
    Route::post('/identificar', [ApiController::class, 'identify'])->name('plantas.identify');

   Route::get('/plantas/jogo', function () {

    $plantas = [
        ["nome" => "Azedinha", "imagem" => asset('storage/image/azedinha.png')],
        ["nome" => "Barba de Falcão", "imagem" => asset('storage/image/barba_de_falcao.png')],
        ["nome" => "Brilhantina", "imagem" => asset('storage/image/brilhantina.png')],
        ["nome" => "Capim Estrela Amarela", "imagem" => asset('storage/image/capim_estrela_amarela.png')],
        ["nome" => "Cravo do Mato", "imagem" => asset('storage/image/cravo_do_mato.png')],
        ["nome" => "Croton", "imagem" => asset('storage/image/croton.png')],
        ["nome" => "Erva Cinderela", "imagem" => asset('storage/image/erva_cinderela.png')],
        ["nome" => "Fazendeiro", "imagem" => asset('storage/image/fazendeiro.png')],
    ];

    return view('site.jogo', compact('plantas'));

})->name('plantas.game');
});
