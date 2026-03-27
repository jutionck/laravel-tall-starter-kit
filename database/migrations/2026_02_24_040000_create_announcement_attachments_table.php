<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('announcement_attachments', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('announcement_id')
                ->constrained('announcements')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();
            $table->string('name');
            $table->string('file_path');
            $table->string('file_name');
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['announcement_id', 'is_active'], 'announcement_attachments_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('announcement_attachments');
    }
};

