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
        if (!Schema::hasColumn('books', 'deleted_at')) {
            Schema::table('books', function (Blueprint $table) {
                $table->softDeletes();
            });
        }

        if (!Schema::hasColumn('peminjaman_buku', 'deleted_at')) {
            Schema::table('peminjaman_buku', function (Blueprint $table) {
                $table->softDeletes();
            });
        }

        if (!Schema::hasColumn('data_masuk_buku', 'deleted_at')) {
            Schema::table('data_masuk_buku', function (Blueprint $table) {
                $table->softDeletes();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Careful with dropping if we didn't add it, but strictly speaking down() should reverse up().
        // Since we are adding it conditionally, maybe only drop if we added it? 
        // Or just leave it for now. For safety, let's try to drop if exists.
        
        if (Schema::hasColumn('books', 'deleted_at')) {
            // Uncomment if you really want to drop it, but since it might have existed before, risky.
            // Schema::table('books', function (Blueprint $table) {
            //     $table->dropSoftDeletes();
            // });
        }
        
        // Assume these didn't exist before this patch
        if (Schema::hasColumn('peminjaman_buku', 'deleted_at')) {
            Schema::table('peminjaman_buku', function (Blueprint $table) {
                $table->dropSoftDeletes();
            });
        }

        if (Schema::hasColumn('data_masuk_buku', 'deleted_at')) {
            Schema::table('data_masuk_buku', function (Blueprint $table) {
                $table->dropSoftDeletes();
            });
        }
    }
};
