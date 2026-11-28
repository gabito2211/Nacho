<?php

namespace Database\Seeders;

use App\Models\ArtistProfile;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $email = env('ADMIN_EMAIL', 'admin@nacho.test');
        $password = env('ADMIN_PASSWORD', 'password');
        User::query()->updateOrCreate(
            ['email' => $email],
            ['name' => 'Admin', 'password' => Hash::make($password), 'email_verified_at' => now()]
        );
        ArtistProfile::query()->firstOrCreate([], [
            'first_name' => 'Nombre',
            'last_name' => 'Apellido',
            'alias' => 'Nacho',
            'description' => 'Descripción del artista.',
            'about_me' => 'Sobre mí.',
        ]);
    }
}
