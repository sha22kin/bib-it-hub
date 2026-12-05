<?php

use App\Models\User;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Str;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('admin:create {email} {--name=Admin}', function (string $email) {
    $user = User::where('email', $email)->first();

    if ($user) {
        $user->is_admin = true;
        $user->save();
        $this->info("{$email} is now an admin.");

        return;
    }

    $password = Str::password(12, symbols: false);
    $user = User::create(['name' => $this->option('name'), 'email' => $email, 'password' => $password]);
    $user->is_admin = true;
    $user->save();

    $this->info('Admin created.');
    $this->line("Email:    {$email}");
    $this->line("Password: {$password}");
})->purpose('Create an admin account, or give an existing user admin access');
