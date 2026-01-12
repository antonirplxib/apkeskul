<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Create admin user via CLI: php artisan make:admin email password --name="Full Name" --phone="08xx"
Artisan::command('make:admin {email} {password} {--name=} {--phone=}', function ($email, $password) {
    $name = $this->option('name') ?: 'Admin';
    $phone = $this->option('phone') ?: null;

    if (User::where('email', $email)->exists()) {
        $this->error("User with email {$email} already exists.");
        return 1;
    }

    $user = User::create([
        'name' => $name,
        'email' => $email,
        'password' => Hash::make($password),
        'phone' => $phone,
        'role' => 'admin',
    ]);

    $this->info("Admin user created: {$user->email}");
})->describe('Create an admin user');
