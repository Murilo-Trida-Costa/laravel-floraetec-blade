<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

//Incluindo a classe para utlizar as seeders
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Plantas extends Model
{
    //Propriedade necessaria para utilizar a factory
    use HasFactory;

    //Mostrando qual tabela o model irá utlizar
    protected $table = 'plantas';
}
