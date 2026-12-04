<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
        Schema::create('manga_alter_name', function (Blueprint $table) {
            $table->foreignId('mangaId')
                ->constrained('manga', "mangaId")
                ->cascadeOnDelete();
            $table
                ->foreignId('alterNameId')
                ->constrained('alter_name', 'alterNameId')->cascadeOnDelete();
            $table->primary(['mangaId', 'alterNameId']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('manga_alter_name');
    }
};
