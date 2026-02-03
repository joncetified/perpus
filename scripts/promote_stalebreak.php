<?php

require __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

$email = 'stalebreak082@gmail.com'; // Target email

// 1. Get Super Admin Level ID
$superAdminLevel = DB::table('levels')->where('nama_level', 'Super Admin')->first();

if (!$superAdminLevel) {
    echo "Error: Level 'Super Admin' not found.\n";
    exit(1);
}

// 2. Find User
$user = DB::table('users')->where('email', $email)->first();

if (!$user) {
    echo "Error: User with email '$email' not found.\n";
    exit(1);
}

// 3. Update User
DB::table('users')->where('id', $user->id)->update([
    'level_id' => $superAdminLevel->id,
    'updated_at' => now()
]);

echo "Success: User '$email' has been promoted to 'Super Admin' (Level ID: $superAdminLevel->id).\n";
