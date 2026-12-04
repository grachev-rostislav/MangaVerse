<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
        Schema::create('user_manga_catalog', function (Blueprint $table) {
            $table->foreignId('catalogId')->constrained('manga_catalog', 'catalogId')->cascadeOnDelete();
            $table->foreignId('mangaId')->constrained('manga', 'mangaId')->cascadeOnDelete();

            $table->primary(['catalogId', 'mangaId']);
        });

    }

    public function down(): void
    {
        Schema::dropIfExists('user_manga_catalog');
    }
};
