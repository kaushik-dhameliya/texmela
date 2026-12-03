<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('design_files', function (Blueprint $table) {
            $table->string('review_status')->default('approved')->after('is_active');
            $table->text('review_note')->nullable()->after('review_status');
        });
    }

    public function down(): void
    {
        Schema::table('design_files', function (Blueprint $table) {
            $table->dropColumn(['review_status', 'review_note']);
        });
    }
};
