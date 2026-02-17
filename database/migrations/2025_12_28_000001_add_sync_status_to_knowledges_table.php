<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::connection('data')->table('knowledges', function (Blueprint $table) {
            $table->string('sync_status', 20)->default('pending')->after('is_active');
            $table->timestamp('synced_at')->nullable()->after('sync_status');
            $table->text('sync_error')->nullable()->after('synced_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::connection('data')->table('knowledges', function (Blueprint $table) {
            $table->dropColumn(['sync_status', 'synced_at', 'sync_error']);
        });
    }
};
