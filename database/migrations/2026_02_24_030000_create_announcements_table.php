<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('announcements', function (Blueprint $table): void {
            $table->id();
            $table->string('title');
            $table->text('content');
            $table->string('type', 50)->default('PENGUMUMAN');
            $table->string('letter_number', 100);
            $table->date('created_date');
            $table->date('publish_date');
            $table->foreignId('author_id')->constrained('users')->cascadeOnUpdate()->restrictOnDelete();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['type', 'is_active']);
            $table->index(['publish_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('announcements');
    }
};

