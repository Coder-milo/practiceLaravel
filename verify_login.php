<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Hash;

$email = 'usuario@example.com';
$password = 'camilo123';

$user = User::where('email', $email)->first();

if (!$user) {
    echo "User NOT FOUND.\n";
    exit(1);
}

echo "User Found: {$user->id} - {$user->name} ({$user->email})\n";
echo "Role: {$user->role}\n";

if (Hash::check($password, $user->password)) {
    echo "Password MATCHES.\n";
} else {
    echo "Password DOES NOT MATCH.\n";
    // Attempt to fix it
    $user->password = Hash::make($password);
    $user->save();
    echo "Password RESET to 'camilo123'. Try logging in now.\n";
}
