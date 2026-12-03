<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('design_files', function (Blueprint $table) {
            $table->id();
            $table->foreignId('design_id')->constrained()->cascadeOnDelete();
            $table->string('format', 20);
            $table->string('file_path');
            $table->boolean('is_active')->default(true);
            $table->unsignedBigInteger('file_size')->nullable();
            $table->string('checksum')->nullable();
            $table->timestamps();
            $table->index(['design_id', 'format', 'is_active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('design_files');
    }
};
