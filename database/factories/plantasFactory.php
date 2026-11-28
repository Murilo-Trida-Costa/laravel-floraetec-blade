<?php

namespace Database\Factories;

use App\Models\plantas;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<plantas>
 */
//Classe respondavem por cirar dados falso para popular o banco de dados
class plantasFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    //Método onde se escreve os dados falsos
    public function definition(): array
    {
        //Callback da função que retorna os dados falsos
        return [
            'nome' => $this->faker->unique()->word(),
            'reino' => $this->faker->unique()->word(),
            'filo' => $this->faker->unique()->word(),
            'classe' => $this->faker->unique()->word(),
            'ordem' => $this->faker->unique()->word(),
            'familia' => $this->faker->unique()->word(),
            'genero' => $this->faker->unique()->word(),
            'especie' => $this->faker->unique()->word(),
            'origem' => $this->faker->text(),
            'habitat' => $this->faker->text(),
            'epoca_reproducao' => $this->faker->unique()->word(),
            'benificios' => $this->faker->text(),
            'maleficios' => $this->faker->text(),
            'poda' => $this->faker->unique()->word(),
            'estincao' => $this->faker->unique()->word(),
            'plantas_companheiras' => $this->faker->text(),
            'curiosidade' => $this->faker->text(),
            'imagem' => $this->faker->imageUrl(640, 480, 'plants', true),
        ];
    }
}
