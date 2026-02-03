<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Add 'menunggu_persetujuan' and 'ditolak' to the enum
        DB::statement("ALTER TABLE `peminjaman_buku` MODIFY COLUMN `status` ENUM('dipinjam', 'dikembalikan', 'menunggu_persetujuan', 'ditolak') NOT NULL DEFAULT 'menunggu_persetujuan'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Warning: This down migration might fail if there are records with 'menunggu_persetujuan' or 'ditolak'
        DB::statement("ALTER TABLE `peminjaman_buku` MODIFY COLUMN `status` ENUM('dipinjam', 'dikembalikan') NOT NULL DEFAULT 'dipinjam'");
    }
};
