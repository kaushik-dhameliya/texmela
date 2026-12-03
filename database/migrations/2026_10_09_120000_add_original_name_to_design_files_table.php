<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('design_files', function (Blueprint $table) {
            $table->string('original_name')->nullable()->after('format');
        });
    }

    public function down(): void
    {
        Schema::table('design_files', function (Blueprint $table) {
            $table->dropColumn('original_name');
        });
    }
};
