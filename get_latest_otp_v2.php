<?php

use App\Models\User;

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);

$kernel->bootstrap();

$users = User::orderBy('id', 'desc')->take(3)->get();

foreach ($users as $user) {
    echo "ID: " . $user->id . PHP_EOL;
    echo "Email: " . $user->email . PHP_EOL;
    echo "OTP Code: " . $user->otp_code . PHP_EOL;
    echo "Created At: " . $user->created_at . PHP_EOL;
    echo "-------------------------" . PHP_EOL;
}
