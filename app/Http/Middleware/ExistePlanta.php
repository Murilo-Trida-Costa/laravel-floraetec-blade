<?php

namespace App\Http\Middleware;

use App\Models\Plantas;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Symfony\Component\HttpFoundation\Response;

//Classe responsavel por fazer um filtragem para verifcar se a planta exite
class ExistePlanta
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    //Função que realiza a verificação
    public function handle(Request $request, Closure $next): Response
    {
        //Pegando o id da planta da requisição
        $id = $request->id;

        //Instanciando o model de Planta
        $planta = new Plantas();

        //Procurando a planta
        $existe = $planta::find($id);

        //Verificando se a planta não existe
        if($existe == null){

            //Redirecionando para login
            return redirect(route('index'));
        }else{

            //Se caso a planta existir prosegue com a requisição
            return $next($request);
        }
    }
}
