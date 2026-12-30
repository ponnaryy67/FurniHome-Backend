<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('fix:login {email}', function (string $email) {
    $u = \App\Models\User::firstOrNew(['email' => $email]);

    if ($u->role === 'admin') {
        return $this->error('This is an admin account. Use your customer email.');
    }

    $u->forceFill([
        'name' => $u->name ?: 'Pon Nary',
        'role' => 'customer',
        'password' => '12345678',
    ])->save();

    $this->info('Database: '.\Illuminate\Support\Facades\DB::getDatabaseName());
    $this->table(['id', 'email', 'role'], \App\Models\User::all(['id', 'email', 'role'])->toArray());
    $this->info(\Illuminate\Support\Facades\Auth::validate(['email' => $email, 'password' => '12345678']) ? 'PASSWORD OK' : 'PASSWORD FAILED');
});


