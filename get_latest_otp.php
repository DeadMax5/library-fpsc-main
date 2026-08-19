<?php

use App\Models\User;

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);

$kernel->bootstrap();

$user = User::latest()->first();

if ($user) {
    echo "Latest User: " . $user->email . PHP_EOL;
    echo "OTP Code: " . $user->otp_code . PHP_EOL;
    echo "Created At: " . $user->created_at . PHP_EOL;
} else {
    echo "No users found." . PHP_EOL;
}
