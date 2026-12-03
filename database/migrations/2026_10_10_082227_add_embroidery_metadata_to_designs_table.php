<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('designs', function (Blueprint $table): void {
            $table->string('design_code')->nullable()->unique()->after('title');
            $table->string('area', 10)->nullable()->after('category_id');
            $table->unsignedTinyInteger('needle_count')->nullable()->after('area');
            $table->json('supported_formats')->nullable()->after('needle_count');
            $table->text('details')->nullable()->after('description');
            $table->json('gallery_images')->nullable()->after('cover_image');
        });
    }

    public function down(): void
    {
        Schema::table('designs', function (Blueprint $table): void {
            $table->dropUnique(['design_code']);
            $table->dropColumn(['design_code', 'area', 'needle_count', 'supported_formats', 'details', 'gallery_images']);
        });
    }
};
