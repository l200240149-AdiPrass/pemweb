<?php

use App\Models\User;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Validator;

Artisan::command('admin:buat', function () {
    $values = [
        'name' => $this->ask('Nama administrator'),
        'email' => $this->ask('Email'),
        'password' => $this->secret('Kata sandi (minimal 12 karakter)'),
        'password_confirmation' => $this->secret('Ulangi kata sandi'),
    ];
    $validator = Validator::make($values, [
        'name' => 'required|string|max:120',
        'email' => 'required|email|max:254|unique:users,email',
        'password' => 'required|string|min:12|max:64|confirmed',
    ]);
    if ($validator->fails()) {
        foreach ($validator->errors()->all() as $message) {
            $this->error($message);
        }
        return 1;
    }
    User::create(array_intersect_key($validator->validated(), array_flip(['name', 'email', 'password'])) + ['is_admin' => true]);
    $this->info('Administrator berhasil dibuat.');
    return 0;
})->purpose('Membuat akun administrator secara lokal');
