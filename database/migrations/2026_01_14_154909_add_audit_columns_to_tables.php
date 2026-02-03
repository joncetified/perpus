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
        $tables = ['books', 'users', 'peminjaman_buku', 'data_masuk_buku'];
        foreach ($tables as $tableName) {
            Schema::table($tableName, function (Blueprint $table) {
                // Check if columns exist before adding to avoid errors if partial migration happened
                if (!Schema::hasColumn($table->getTable(), 'created_by')) {
                    $table->unsignedBigInteger('created_by')->nullable();
                }
                if (!Schema::hasColumn($table->getTable(), 'updated_by')) {
                    $table->unsignedBigInteger('updated_by')->nullable();
                }
                if (!Schema::hasColumn($table->getTable(), 'deleted_at')) {
                    $table->softDeletes();
                }
            });
        }
    }

    public function down(): void
    {
        $tables = ['books', 'users', 'peminjaman_buku', 'data_masuk_buku'];
        foreach ($tables as $tableName) {
            Schema::table($tableName, function (Blueprint $table) {
                $table->dropColumn(['created_by', 'updated_by']);
                $table->dropSoftDeletes();
            });
        }
    }
};
