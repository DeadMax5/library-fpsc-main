<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Book;
use App\Models\AuditLog;
use App\Models\User;

echo "--- Last 3 Books ---\n";
Book::latest()->take(3)->get()->each(function ($b) {
    echo "ID: {$b->id} | Title: '{$b->title}' | Author: '{$b->author}' | CreatedBy: '{$b->created_by}'\n";
});

echo "\n--- Last 3 Audit Logs ---\n";
AuditLog::latest()->take(3)->get()->each(function ($a) {
    echo "ID: {$a->id} | UserName: '{$a->user_name}' | Action: '{$a->action}' | BookID: '{$a->book_id}'\n";
});

echo "\n--- Last 3 Users ---\n";
User::latest()->take(3)->get()->each(function ($u) {
    echo "ID: {$u->id} | FullName: '{$u->full_name}' | UserName: '{$u->username}'\n";
});
