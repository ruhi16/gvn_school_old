<?php

require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

// Create roles
$roles = [
    ['name' => 'Student', 'description' => 'Student Role'],
    ['name' => 'Sub Admin', 'description' => 'Sub Admin Role'],
    ['name' => 'Office', 'description' => 'Office Role'],
    ['name' => 'Admin', 'description' => 'Admin Role'],
    ['name' => 'Super Admin', 'description' => 'Super Admin Role'],
];

foreach ($roles as $r) {
    Role::create($r);
}

echo "Roles created:\n";
Role::all()->each(function($r) {
    echo $r->id . ' ' . $r->name . "\n";
});

// Create admin user (role_id = 4)
$admin = User::create([
    'name' => 'Admin User',
    'email' => 'admin@example.com',
    'password' => Hash::make('password'),
    'role_id' => 4,
    'status' => 1,
]);

echo "\nAdmin user created:\n";
echo $admin->id . ' ' . $admin->name . ' ' . $admin->email . ' role_id: ' . $admin->role_id . "\n";

// Create super admin user (role_id = 5)
$superAdmin = User::create([
    'name' => 'Super Admin',
    'email' => 'superadmin@example.com',
    'password' => Hash::make('password'),
    'role_id' => 5,
    'status' => 1,
]);

echo "\nSuper admin user created:\n";
echo $superAdmin->id . ' ' . $superAdmin->name . ' ' . $superAdmin->email . ' role_id: ' . $superAdmin->role_id . "\n";

// Create session first
$session = \App\Models\Session::create([
    'name' => '2024-2025',
    'code' => '24-25',
    'stdate' => '2024-04-01',
    'entdate' => '2025-03-31',
    'status' => 'active',
    'is_active' => true,
]);

echo "Session created: " . $session->name . "\n";

// Create school
$school = \App\Models\School::create([
    'name' => 'Test School',
    'code' => 'TS001',
    'vill' => 'Test Village',
    'po' => 'Test PO',
    'ps' => 'Test PS',
    'pin' => '123456',
    'dist' => 'Test District',
    'status' => 'active',
    'is_active' => true,
    'session_id' => $session->id,
]);

echo "\nSchool created: " . $school->name . "\n";

echo "Session created: " . $session->name . "\n";

echo "\nDone! You can now login with:\n";
echo "Admin: admin@example.com / password (role_id=4)\n";
echo "Super Admin: superadmin@example.com / password (role_id=5)\n";