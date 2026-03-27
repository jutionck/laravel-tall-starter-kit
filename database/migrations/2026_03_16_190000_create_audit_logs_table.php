<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
  public function up(): void
  {
    Schema::create('audit_logs', function (Blueprint $table): void {
      $table->id();
      $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
      $table->string('action', 120);
      $table->string('entity_type', 120)->nullable();
      $table->unsignedBigInteger('entity_id')->nullable();
      $table->text('description')->nullable();
      $table->json('meta')->nullable();
      $table->string('ip_address', 45)->nullable();
      $table->text('user_agent')->nullable();
      $table->timestamp('created_at')->useCurrent();

      $table->index(['action', 'created_at']);
      $table->index(['entity_type', 'entity_id']);
    });
  }

  public function down(): void
  {
    Schema::dropIfExists('audit_logs');
  }
};
