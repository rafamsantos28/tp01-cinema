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
        Schema::create('filmes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('realizador_id')
                ->constrained('realizadores')
                ->restrictOnDelete();
            $table->string('titulo', 150);
            $table->string('genero', 30)->index();
            $table->unsignedSmallInteger('ano');
            $table->unsignedSmallInteger('duracao');
            $table->string('classificacao', 5);
            $table->text('sinopse');
            $table->string('cartaz_url', 255);
            $table->date('adicionado_em');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('filmes');
    }
};
