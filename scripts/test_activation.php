<?php

require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

$token = Str::random(64);
$email = 'test'.time().'@example.com';

$tamu = DB::table('levels')->where('nama_level', 'tamu')->value('id');
if (! $tamu) {
    $tamu = DB::table('levels')->insertGetId([
        'nama_level' => 'tamu',
        'created_at' => now(),
        'updated_at' => now(),
    ]);
}

DB::table('users')->insert([
    'name' => 'Test User',
    'email' => $email,
    'password' => bcrypt('secret123'),
    'activation_code' => $token,
    'email_verified_at' => null,
    'level_id' => $tamu,
    'created_at' => now(),
    'updated_at' => now(),
]);

Mail::to($email)->send(new App\Mail\ActivationEmail('Test User', $token));

echo "CREATED $email TOKEN=$token\n";
echo "Check storage/logs/laravel.log for the logged email content.\n";
