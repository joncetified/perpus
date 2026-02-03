<?php

require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

$token = $argv[1] ?? null;
if (! $token) {
    $row = DB::table('users')->whereNotNull('activation_code')->orderByDesc('created_at')->first();
    if (! $row) {
        echo "No user with activation_code found.\n";
        exit(1);
    }
    $token = $row->activation_code;
}

$user = DB::table('users')->where('activation_code', $token)->first();
if (! $user) {
    echo "Token tidak ditemukan atau sudah digunakan.\n";
    exit(1);
}

DB::table('users')->where('id', $user->id)->update([
    'email_verified_at' => now(),
    'activation_code' => null,
    'updated_at' => now(),
]);

echo "Akun (id={$user->id}, email={$user->email}) sudah diaktivasi.\n";
