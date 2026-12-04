<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
        Schema::create('manga_genre', function (Blueprint $table) {
            $table->foreignId('mangaId')
                ->constrained('manga', 'mangaId')
                ->cascadeOnDelete();
            $table->string('genreName');
            $table->foreign('genreName') //Так как нестандартный тип первичного ключа
                ->references('genreName')->on('genre')
                ->cascadeOnDelete();
            $table->primary(['mangaId', 'genreName']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('manga_genre');
    }
};
