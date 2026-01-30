<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;

$user = User::where('email', 'jose@gmail.com')->first();
if ($user) {
    $user->role = 'admin';
    $user->save();
    echo "User role updated to admin for jose@gmail.com\n";
} else {
    echo "User jose@gmail.com not found\n";
}
