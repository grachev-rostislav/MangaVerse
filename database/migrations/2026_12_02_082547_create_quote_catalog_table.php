<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
        Schema::create('quote_catalog', function (Blueprint $table) {
            $table->id('catalogId');
            $table->foreignId('userId')->constrained('users')->cascadeOnDelete();
            $table->string('catalogName');
            $table->unique(['userId', 'catalogName']);
        });
    }


    public function down(): void
    {
        Schema::dropIfExists('quote_catalog');
    }
};
