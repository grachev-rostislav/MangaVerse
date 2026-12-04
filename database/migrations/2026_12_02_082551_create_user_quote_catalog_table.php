<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
        Schema::create('user_quote_catalog', function (Blueprint $table) {
            $table->foreignId('catalogId')->constrained('quote_catalog', 'catalogId')->cascadeOnDelete();
            $table->foreignId('quoteId')->constrained('quote', 'quoteId')->cascadeOnDelete();

            $table->primary(['catalogId', 'quoteId']);
        });

    }

    public function down(): void
    {
        Schema::dropIfExists('user_quote_catalog');
    }
};
