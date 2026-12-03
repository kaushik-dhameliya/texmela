<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('design_files', function (Blueprint $table) {
            $table->boolean('is_active')->default(true)->after('file_path');
            $table->dropUnique(['design_id', 'format']);
            $table->index(['design_id', 'format', 'is_active']);
        });
    }

    public function down(): void
    {
        Schema::table('design_files', function (Blueprint $table) {
            $table->dropIndex(['design_id', 'format', 'is_active']);
            $table->dropColumn('is_active');
            $table->unique(['design_id', 'format']);
        });
    }
};
