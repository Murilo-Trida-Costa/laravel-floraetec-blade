<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SearchMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {   
        //Verifica se foi envia uma requisição vazia
        if($request->nome == ""){
            //Redirecuiando para rota de index
            return redirect()->route('index');
        }

        return $next($request);
    }
}
