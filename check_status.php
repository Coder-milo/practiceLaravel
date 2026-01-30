<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Schema;

echo "--- Columns in users table ---\n";
print_r(Schema::getColumnListing('users'));

echo "\n--- Admin User Status ---\n";
$user = User::where('email', 'jose@gmail.com')->first();
if ($user) {
    echo "User found: " . $user->email . "\n";
    echo "Role: " . $user->role . "\n";
} else {
    echo "User jose@gmail.com NOT FOUND\n";
}
