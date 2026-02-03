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
        Schema::table('peminjaman_buku', function (Blueprint $table) {
            if (! Schema::hasColumn('peminjaman_buku', 'wa_notification_sent')) {
                $table->boolean('wa_notification_sent')->default(false)->after('status');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('peminjaman_buku', function (Blueprint $table) {
            if (Schema::hasColumn('peminjaman_buku', 'wa_notification_sent')) {
                $table->dropColumn('wa_notification_sent');
            }
        });
    }
};
