<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\Profile;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run()
    {
        // Usuario administrador
        User::create([
            'name'               => 'Administrador',
            'email'              => 'admin@example.com',
            'email_verified_at'  => now(),
            'password'           => '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', // password
            'remember_token'     => Str::random(10),
        ]);

        // Perfil inicial (requerido para que la vista pública no explote con null)
        Profile::create([
            'name'       => 'Tu Nombre',
            'title'      => 'Desarrollador Web',
            'phone'      => '+503 0000-0000',
            'email'      => 'correo@ejemplo.com',
            'address'    => 'San Salvador, El Salvador',
            'birth_date' => '2000-01-01',
            'about'      => 'Soy un desarrollador apasionado por crear aplicaciones web modernas y funcionales.',
            'photo'      => null,
        ]);
    }
}
