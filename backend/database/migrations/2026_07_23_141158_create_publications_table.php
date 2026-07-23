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
        Schema::create('publications', function (Blueprint $table) {
            $table->id();
            // Chave estrangeira ligando ao User. cascadeOnDelete garante que se o usuário for apagado, os posts dele também somem.
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            $table->string('title');
            $table->text('content')->nullable(); // nullable porque o teste diz "conteúdo ou legenda", pode ser vazio.

            // Vamos usar string simples para manter o KISS. O FormRequest vai garantir que só entrem os valores certos.
            $table->string('social_network');
            $table->string('status')->default('draft'); // Padrão: Rascunho

            $table->dateTime('scheduled_at')->nullable();
            $table->dateTime('published_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('publications');
    }
};
