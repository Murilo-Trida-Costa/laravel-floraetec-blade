<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ApiController extends Controller
{
    //Função que carrega a tela para escolha da planta
    public function index(){
        return view('api/search');
    }

    //Função que identifica a planta
    public function identify(Request $request)
    {
        // Valida se o arquivo é uma imagem de até 5MB
        $request->validate([
            'image' => 'required|image|max:5120',
        ]);

        //Pegando a chave da API do .env
        $apiKey = env('PLANTNET_API_KEY');
        //Pegando a imagem da requisição
        $image = $request->file('image');

        //Consuma da API no laravel atravez da Http
        $response = Http::attach(
            //Passando a 'images' que é o campo necessario da a api | Envia também a imagem em forma binario e tambem o nome da planta
            'images', file_get_contents($image->path()), $image->getClientOriginalName()
        
        //Enviando a requisição POST para o servidor da Pl@antNet, realiza a passagem da chave da API e da lingua na saiada
        )->post("https://my-api.plantnet.org/v2/identify/all?api-key={$apiKey}&lang=pt", [
            //Deixa por conta do servidor descobrir se é uma flor, um fruto, etc
            'organs' => 'auto'
        ]);

        //Verificando se foi possivel identificar a planta | Resposta do servidor na faixa do 200
        if ($response->successful()) {

            //Desconvertenda o response de Json para um Array
            $data = $response->json();
            
            //Verifica se o resultado não está vazio
            if (!empty($data['results'])) {

                //Pegando o resultado do api | Dos resultados, apenas a primeria planta
                $bestMatch = $data['results'][0];

                //Retornando para view de identificação e passando a planta de parametro
                return view('api/identify', ['plant' => $bestMatch]);
            }
        }

        //Casso occo algum erro, retorna para a view anterior e aviso o usuário com uma menssagem passada atravez sa session temporaria
        return back()->with('error', 'Não foi possível identificar a planta. Tente com uma imagem mais nítida.');
    }
}
