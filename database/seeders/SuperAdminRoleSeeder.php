<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SuperAdminRoleSeeder extends Seeder
{
    public function run()
    {
        // Insert Super Admin role if not exists
        // Assuming 'nama_level' is the column name based on previous observations of levels table
        DB::table('levels')->updateOrInsert(
            ['nama_level' => 'Super Admin'],
            ['created_at' => now(), 'updated_at' => now()]
        );
    }
}
