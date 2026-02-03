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
        // Insert default Operating Hours
        $settings = [
            ['key' => 'app_start_hour', 'value' => '08:00', 'type' => 'text', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'app_end_hour', 'value' => '16:00', 'type' => 'text', 'created_at' => now(), 'updated_at' => now()],
        ];

        foreach ($settings as $s) {
            DB::table('settings')->updateOrInsert(
                ['key' => $s['key']],
                $s
            );
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('settings')->whereIn('key', ['app_start_hour', 'app_end_hour'])->delete();
    }
};
