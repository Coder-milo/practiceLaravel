<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;

$admin = User::create([
    'name' => 'José Admin',
    'email' => 'jose@gmail.com',
    'password' => bcrypt('camilo123'),
    'role' => 'admin',
]);

$user = User::create([
    'name' => 'Usuario Normal',
    'email' => 'usuario@example.com',
    'password' => bcrypt('camilo123'),
    'role' => 'user',
]);

echo "✓ Admin creado: jose@gmail.com\n";
echo "✓ Usuario creado: usuario@example.com\n";
