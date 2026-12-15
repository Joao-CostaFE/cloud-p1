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
        Schema::create('jogos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('estudio_id')->constrained()->cascadeOnDelete();
            $table->string('titulo', 120);
            $table->string('plataforma', 40);
            $table->string('genero', 50);
            $table->date('data_lancamento');
            $table->decimal('preco', 6, 2)->unsigned()->default(0);
            $table->unsignedTinyInteger('pontuacao')->nullable();
            $table->text('descricao')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jogos');
    }
};
