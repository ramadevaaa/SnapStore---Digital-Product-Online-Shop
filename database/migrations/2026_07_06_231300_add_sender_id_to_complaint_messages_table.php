<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * [FIX #10] Menambahkan sender_id untuk audit trail pesan chat.
     */
    public function up(): void
    {
        Schema::table('complaint_messages', function (Blueprint $table) {
            if (!Schema::hasColumn('complaint_messages', 'sender_id')) {
                $table->unsignedBigInteger('sender_id')->nullable()->after('sender_type');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('complaint_messages', function (Blueprint $table) {
            $table->dropColumn('sender_id');
        });
    }
};
