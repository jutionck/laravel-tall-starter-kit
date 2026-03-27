<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
  public function up(): void
  {
    Schema::create('system_settings', function (Blueprint $table): void {
      $table->id();
      $table->string('key', 120)->unique();
      $table->text('value')->nullable();
      $table->unsignedBigInteger('updated_by')->nullable();
      $table->timestamps();

      $table->index('updated_by');
    });
  }

  public function down(): void
  {
    Schema::dropIfExists('system_settings');
  }
};
