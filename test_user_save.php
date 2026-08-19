<?php

use App\Models\User;
use Illuminate\Support\Facades\Schema;

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "Checking columns...\n";
$columns = Schema::getColumnListing('users');
$required = ['education_level', 'phone_number', 'age_group'];

foreach ($required as $col) {
    if (in_array($col, $columns)) {
        echo "[OK] Column '$col' exists.\n";
    } else {
        echo "[FAIL] Column '$col' MISSING!\n";
    }
}

echo "\nTesting Model Save...\n";
try {
    $user = User::first();
    if (!$user) {
        echo "No users found to test update.\n";
        exit;
    }

    echo "Updating user {$user->id}...\n";
    $user->phone_number = '1234567890';
    $user->education_level = 'Bachelor';
    $user->age_group = '20-29';
    $user->save();

    $user->refresh();
    echo "Phone: " . $user->phone_number . "\n";
    echo "Education: " . $user->education_level . "\n";
    echo "Age: " . $user->age_group . "\n";

    if ($user->phone_number == '1234567890') {
        echo "Update SUCCESSFUL.\n";
    } else {
        echo "Update FAILED.\n";
    }

} catch (\Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
