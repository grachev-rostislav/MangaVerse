<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
        Schema::create('quote_tag', function (Blueprint $table) {
            $table->foreignId('quoteId')
                ->constrained('quote', 'quoteId')
                ->cascadeOnDelete();
            $table->string('tagName');
            $table->foreign('tagName')
                ->references('tagName')->on('tag')
                ->cascadeOnDelete();
            $table->primary(['quoteId', 'tagName']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quote_tag');
    }
};
