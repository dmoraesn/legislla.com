<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('materias', function (Blueprint $table) {
            $table->id();
            $table->string('numero')->nullable();
            $table->year('ano');
            $table->string('tipo'); // Indicação, Ofício, Projeto de Lei etc.
            $table->string('autor');
            $table->string('categoria')->nullable();
            $table->string('titulo');
            $table->text('ementa')->nullable();
            $table->text('problema_identificado')->nullable();
            $table->text('solucao_sugerida')->nullable();
            $table->text('amparo_legal')->nullable();
            $table->string('palavras_chave')->nullable();
            $table->string('distrito')->nullable();
            $table->string('comunidade')->nullable();
            $table->string('status')->default('Em Tramitação');
            $table->longText('texto_final')->nullable();
            $table->json('anexos')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('materias');
    }
};
