<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SettingsSeeder extends Seeder
{
    public function run()
    {
        $settings = [
            // General
            ['key' => 'app_name', 'value' => 'PerpusDash', 'type' => 'text'],
            ['key' => 'company_name', 'value' => 'Perpustakaan Daerah', 'type' => 'text'],
            ['key' => 'company_address', 'value' => 'Jl. Pendidikan No. 123, Jakarta', 'type' => 'textarea'],
            ['key' => 'company_phone', 'value' => '(021) 555-0123', 'type' => 'text'],
            ['key' => 'company_email', 'value' => 'info@perpustakaan.go.id', 'type' => 'text'],
            
            // Manager
            ['key' => 'manager_name', 'value' => 'Dr. Budi Santoso', 'type' => 'text'],
            
            // Assets (placeholder paths)
            ['key' => 'logo_path', 'value' => '', 'type' => 'image'], 
        ];

        foreach ($settings as $setting) {
            DB::table('settings')->updateOrInsert(
                ['key' => $setting['key']],
                [
                    'value' => $setting['value'], 
                    'type' => $setting['type'], 
                    'created_at' => now(), 
                    'updated_at' => now()
                ]
            );
        }
    }
}
