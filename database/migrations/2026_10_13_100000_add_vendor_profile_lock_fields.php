<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('vendor_profiles', function (Blueprint $table): void {
            $table->boolean('profile_unlocked')->default(false)->after('kyc_status');
            $table->timestamp('unlock_requested_at')->nullable()->after('profile_unlocked');
        });
    }

    public function down(): void
    {
        Schema::table('vendor_profiles', function (Blueprint $table): void {
            $table->dropColumn(['profile_unlocked', 'unlock_requested_at']);
        });
    }
};
