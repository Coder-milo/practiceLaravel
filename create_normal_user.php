<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Hash;

try {
    $email = 'usuario@example.com';
    $password = 'camilo123';
    
    $user = User::where('email', $email)->first();
    
    if (!$user) {
        $user = new User();
        $user->email = $email;
        $user->name = 'Usuario Normal';
        $user->password = Hash::make($password);
        $user->role = 'user'; // Ensure role is 'user'
        $user->save();
        echo "User created: $email\n";
    } else {
        $user->password = Hash::make($password);
         $user->role = 'user';
        $user->save();
        echo "User updated: $email\n";
    }
} catch (\Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
