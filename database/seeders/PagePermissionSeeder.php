<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PagePermissionSeeder extends Seeder
{
    public function run()
    {
        // Define pages (keys used in checking)
        $pages = [
            'data_master' => 'Akses Data Master (Buku, Peminjaman)',
            'data_user'   => 'Akses Data User',
            'laporan'     => 'Akses Menu Laporan',
            'koleksi'     => 'Akses Koleksi Buku (Member)',
            'riwayat'     => 'Akses Riwayat Peminjaman (Member)',
        ];

        // Get levels
        $levels = DB::table('levels')->get(); // 1=Admin, 2=Petugas, 3=Anggota, 4=Tamu?

        foreach ($levels as $level) {
            foreach ($pages as $pageKey => $Description) {
                $isAccessible = false;

                // Logic 1: Admin (1) & Petugas (2) -> Data Master
                if ($pageKey == 'data_master' && ($level->id == 1 || $level->id == 2)) {
                    $isAccessible = true;
                }

                // Logic 2: Admin (1) -> Data User
                if ($pageKey == 'data_user' && $level->id == 1) {
                    $isAccessible = true;
                }

                // Logic 3: Admin (1) & Tamu/Manager (4) -> Laporan
                // Note: User's code says level 4 for reports?? Let's stick to existing logic.
                if ($pageKey == 'laporan' && ($level->id == 1 || $level->id == 4)) {
                    $isAccessible = true;
                }

                // Logic 4: Anggota (3) -> Koleksi & Riwayat
                if (($pageKey == 'koleksi' || $pageKey == 'riwayat') && $level->id == 3) {
                    $isAccessible = true;
                }

                // Insert
                DB::table('page_permissions')->updateOrInsert(
                    ['level_id' => $level->id, 'page_name' => $pageKey],
                    ['is_accessible' => $isAccessible, 'created_at' => now(), 'updated_at' => now()]
                );
            }
        }
    }
}
