<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Hash;

try {
    $email = 'jose@gmail.com';
    $password = 'camilo123';
    
    $user = User::where('email', $email)->first();
    
    if (!$user) {
        $user = new User();
        $user->email = $email;
        $user->name = 'José Admin';
        $user->password = Hash::make($password);
        $user->save();
        echo "User created with email: $email\n";
    } else {
        $user->password = Hash::make($password);
        $user->save();
        echo "User password updated for: $email\n";
    }
} catch (\Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
