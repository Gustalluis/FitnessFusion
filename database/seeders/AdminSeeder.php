<?php

namespace Database\Seeders;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use RuntimeException;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $admin = config('fitness.admin');

        foreach (['email', 'password', 'cpf', 'data_nascimento'] as $campo) {
            if (blank($admin[$campo])) {
                throw new RuntimeException('Defina ADMIN_'.Str::upper($campo).' no .env antes de rodar o AdminSeeder.');
            }
        }

        if (strlen($admin['password']) < 12) {
            throw new RuntimeException('ADMIN_PASSWORD precisa ter pelo menos 12 caracteres.');
        }
        
        if (! preg_match('/^[0-9]{11}$/', $admin['cpf'])) {
            throw new RuntimeException('ADMIN_CPF deve ter exatamente 11 dígitos, sem pontos ou traço.');
        }


        $email = Str::lower($admin['email']);

        // Mesmo critério do índice único lower(email)
        if (User::whereRaw('lower(email) = ?', [$email])->exists()) {
            $this->command->info("Admin {$email} já existe: nada alterado.");

            return;
        }

        $user = new User;
        $user->forceFill([
            'name' => $admin['name'],
            'email' => $email,
            'password' => $admin['password'], // o cast 'hashed' gera o hash sozinho
            'cpf' => $admin['cpf'],
            'data_nascimento' => $admin['data_nascimento'],
            'role' => Role::Admin,
            'email_verified_at' => now(),
        ])->save();

        $this->command->info("Admin {$email} criado.");
    }
}
