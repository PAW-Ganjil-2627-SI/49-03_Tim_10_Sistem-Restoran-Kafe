<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('restoran:buat-user', function () {
    if (! $this->input->isInteractive()) {
        $this->error('Jalankan dari terminal interaktif.');
        return 1;
    }

    $name = trim((string) $this->ask('Nama User'));
    $email = trim((string) $this->ask('Email User'));
    $validator = validator(compact('name', 'email'), [
        'name' => ['required', 'string', 'max:255'],
        'email' => ['required', 'email', 'max:255'],
    ]);
    if ($validator->fails()) {
        $this->error('Isi nama dan alamat email yang valid.');
        return 1;
    }
    if (\App\Models\User::where('email', $email)->exists()) {
        $this->error('Email sudah terdaftar. Akun lama tidak diubah.');
        return 1;
    }

    $password = $this->secret('Password baru (minimal 12 karakter)', false);
    if (! is_string($password) || mb_strlen($password) < 12 || strlen($password) > 72 || trim($password) === '') {
        $this->error('Gunakan minimal 12 karakter dan maksimal 72 byte.');
        return 1;
    }
    if ($password !== $this->secret('Ulangi password', false)) {
        $this->error('Password berbeda. Akun belum dibuat.');
        return 1;
    }

    $user = new \App\Models\User(['name' => $name, 'email' => $email]);
    $user->role = \App\Models\User::ROLE_USER;
    $user->password = $password;
    $user->saveOrFail();
    $this->info('Akun User berhasil dibuat. Silakan masuk di /login.');
    return 0;
})->purpose('Buat akun User yang hanya dapat melihat informasi restoran');
