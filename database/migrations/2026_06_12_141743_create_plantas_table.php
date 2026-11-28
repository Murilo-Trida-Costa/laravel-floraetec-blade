<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('plantas', function (Blueprint $table) {
            $table->id();
            $table->string('nome');
            $table->string('reino');
            $table->string('filo');
            $table->string('classe');
            $table->string('ordem');
            $table->string('familia');
            $table->string('genero');
            $table->string('especie');
            $table->text('origem');
            $table->text('habitat');
            $table->string('epoca_reproducao');
            $table->text('benificios');
            $table->text('maleficios');
            $table->string('poda');
            $table->string('estincao');
            $table->text('plantas_companheiras');
            $table->text('curiosidade');

            // salvará o local da imagem
            $table->string('imagem');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('plantas');
    }
};
