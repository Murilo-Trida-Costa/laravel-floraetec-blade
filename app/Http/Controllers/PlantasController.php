<?php

namespace App\Http\Controllers;

use App\Models\Plantas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;

class PlantasController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //Innstanciando o objeto do model
        $modelPlantas = new Plantas();

        //Pegando todas as plantas
        $plantas = $modelPlantas::all();

        //Retornando todas as plantas
        return view('site.home', ['plantas' => $plantas]);
    }


    //Função que retorna o home com as com filtro de busca
    public function search(Request $request)
    {
        //Pegando as plantas e filtrando pelo nome
        $plantasFiltradas = Plantas::where('nome', 'LIKE', '%' . $request->nome . '%')->get();

        //Retornando as plantas filtradas
        return view('site.home', ['plantas' => $plantasFiltradas]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //Chamando a view para cadastrar a planta
        return view('site/create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
       //Insntanciando o objeto do model
       $planta = new Plantas();

       //Validadando a imagem
        $request->validate([
            'imagem' => 'required|image|mimes:jpeg,png,jpg,webp'
        ]);

       //Pegando os dados e atribuindo ao model
       $planta->nome = $request->nome;
       $planta->reino = $request->reino;
       $planta->filo = $request->filo;
       $planta->classe = $request->classe;
       $planta->ordem = $request->ordem;
       $planta->familia = $request->familia;
       $planta->genero = $request->genero;
       $planta->especie = $request->especie;
       $planta->epoca_reproducao = $request->epoca_reproducao;
       $planta->poda = $request->poda;
       $planta->estincao = $request->estincao;
       $planta->origem = $request->origem;
       $planta->habitat = $request->habitat;
       $planta->benificios = $request->benificios;
       $planta->maleficios = $request->maleficios;
       $planta->plantas_companheiras = $request->plantas_companheiras;
       $planta->curiosidade = $request->curiosidade;


       //Variavel onde será salvo o caminho da imagem
       $caminhoImagem = null;

       //Verifiacando se a imagem foi enviada e não tem erros
       if($request->hasFile('imagem') && $request->file('imagem')->isValid()){

            //Salva a imagem fisicamente no projeto
            $caminhoImagem = $request->file('imagem')->store('uploads_cadastros', 'public');
       }

       //Atribuindo o valor da imagem ao model
       $planta->imagem = $caminhoImagem;

       //Salvando no banco de dados
       $planta->save();

       //Redirecionando o usuário | Passando as menssagem para a sessão
       return redirect()->route('index')->with('notice', "Cadastrar")->with('nome', $planta->nome); 
       
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //Instanciando o objeto do model
        $modelPlantas = new Plantas();

        //Pegando todas as plantas
        $planta = $modelPlantas::find($id);

        return view('site/detalhe', ['planta' => $planta]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //Insntanciando o model
        $planta = new Plantas();

        //Procurando as plantas
        $dadosPlanta = $planta::find($id);

        return view('site/update', ['planta' => $dadosPlanta]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //Instanciando o model
        $planta = new Plantas();

        //Carregando os dados da planta do banco de dados
        $planta = $planta::find($id);

        //Pegando os dados e atribuindo ao model
       $planta->nome = $request->nome;
       $planta->reino = $request->reino;
       $planta->filo = $request->filo;
       $planta->classe = $request->classe;
       $planta->ordem = $request->ordem;
       $planta->familia = $request->familia;
       $planta->genero = $request->genero;
       $planta->especie = $request->especie;
       $planta->epoca_reproducao = $request->epoca_reproducao;
       $planta->poda = $request->poda;
       $planta->estincao = $request->estincao;
       $planta->origem = $request->origem;
       $planta->habitat = $request->habitat;
       $planta->benificios = $request->benificios;
       $planta->maleficios = $request->maleficios;
       $planta->plantas_companheiras = $request->plantas_companheiras;
       $planta->curiosidade = $request->curiosidade;

       //Variavel onde será salvo o caminho da imagem
       $caminhoImagem = null;

       //Verifiacando se a imagem foi enviada e não tem erros
       if($request->hasFile('imagem') && $request->file('imagem')->isValid()){

            //Salva a imagem fisicamente no projeto
            $caminhoImagem = $request->file('imagem')->store('uploads_cadastros', 'public');

            //Atribuindo o valor da imagem ao model
            $planta->imagem = $caminhoImagem;
       }

       //Alterando o registro
       $planta->save();

       //Redirecionando o usuário | Passando as menssagem para a sessão
       return redirect()->route('index')->with('notice', "Alterar")->with('nome', $planta->nome);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
         //Instanciando o model
         $planta = new Plantas();

         //Carregando os dados da planta do banco de dados
         $planta = $planta::find($id);

         //Deletando a planta
         $planta->delete();

        //Redirecionando o usuário | Passando as menssagem para a sessão
        return redirect()->route('index')->with('notice', "Deletar")->with('nome', $planta->nome); 
    }

    //Método que irá exibir a galeria
    public function galeria(){

       //Innstanciando o objeto do model
       $modelPlantas = new Plantas();

       //Pegando todas as plantas
       $plantas = $modelPlantas::all();

       //Retornando todas as plantas
       return view('site/galeria', ['plantas' => $plantas]);
    }

    //Método para chamar o game
    public function game(){
        return view('site/jogo');
    }
}
