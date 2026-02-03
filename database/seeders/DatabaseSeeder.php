<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Run Role & Seeder Setup
        $this->call([
            \Database\Seeders\SuperAdminRoleSeeder::class,
            \Database\Seeders\PagePermissionSeeder::class,
            \Database\Seeders\SettingsSeeder::class,
        ]);

        // 2. Create or Update a Super Admin User
        // Fetch the ID for Super Admin level
        $superAdminLevelId = \Illuminate\Support\Facades\DB::table('levels')->where('nama_level', 'Super Admin')->value('id');

        // Create the user
        $exists = \Illuminate\Support\Facades\DB::table('users')->where('email', 'superadmin@gmail.com')->exists();
        
        $userId = null;
        if ($exists) {
            \Illuminate\Support\Facades\DB::table('users')->where('email', 'superadmin@gmail.com')->update([
                'name' => 'Super Admin',
                'level_id' => $superAdminLevelId,
                'email_verified_at' => now(),
                'updated_at' => now(),
            ]);
            $userId = \Illuminate\Support\Facades\DB::table('users')->where('email', 'superadmin@gmail.com')->value('id');
        } else {
            $userId = \Illuminate\Support\Facades\DB::table('users')->insertGetId([
                'name' => 'Super Admin',
                'email' => 'superadmin@gmail.com',
                'password' => bcrypt('password'),
                'level_id' => $superAdminLevelId,
                'email_verified_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
        
        // Ensure we have a default jabatan
        $jabatanId = \Illuminate\Support\Facades\DB::table('jabatans')->insertGetId([
            'nama_jabatan' => 'Kepala Perpustakaan',
            'created_at' => now(), 
            'updated_at' => now()
        ]);
        
        // Ensure they have a role entry
        \Illuminate\Support\Facades\DB::table('penjagas')->updateOrInsert(
            ['user_id' => $userId],
            [
                'jabatan_id' => $jabatanId, 
                'no_hp' => '08000000000',
                'created_at' => now(),
                'updated_at' => now()
            ]
        );
    }
}
