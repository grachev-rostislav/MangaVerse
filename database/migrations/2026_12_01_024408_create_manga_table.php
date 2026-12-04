<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('manga', function (Blueprint $table) {
            $table->id('mangaId');
            $table->string('name');
            $table->text('description');
            $table->string('image');
            $table->string('author')->nullable();
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->string('rejectionReason')->nullable();
            $table->foreignId('createdBy')->nullable()
                ->constrained('users')
                ->nullOnDelete(); //Если аккаунт удален, может быть нулевым
            $table->timestamp('moderationCompletedAt')->nullable();

            $table->index('status');
            $table->timestamps();


        });
    }

    public function down(): void
    {
        Schema::dropIfExists('manga');
    }
};
