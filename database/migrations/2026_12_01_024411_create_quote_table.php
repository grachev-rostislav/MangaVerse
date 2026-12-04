<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
        Schema::create('quote', function (Blueprint $table) {
            $table->id('quoteId');
            $table->foreignId('mangaId')->nullable()
                ->constrained('manga', 'mangaId')
                ->nullOnDelete();
            $table->string('heroName')->nullable();
            $table->text('text');
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->string('rejectionReason')->nullable();
            $table->foreignId('createdBy')->nullable()
                ->constrained('users')
                ->nullOnDelete();
            $table->timestamp('moderationCompletedAt')->nullable();
            $table->index(['status', 'mangaId']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quote');
    }
};
