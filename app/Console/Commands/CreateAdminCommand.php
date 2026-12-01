<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class CreateAdminCommand extends Command
{
    protected $signature = 'app:create-admin
                            {--name= : Nom de l’administrateur}
                            {--email= : Adresse email de connexion}
                            {--password= : Mot de passe}';

    protected $description = 'Créer ou mettre à jour le compte administrateur du portfolio';

    public function handle(): int
    {
        $name = $this->option('name') ?: $this->ask('Nom de l’administrateur', env('ADMIN_NAME', 'Alex Mercer'));
        $email = $this->option('email') ?: $this->ask('Email administrateur', env('ADMIN_EMAIL', 'admin@portfolio.local'));
        $password = $this->option('password') ?: $this->secret('Mot de passe administrateur (min. 8 caractères)');

        if (!$password || strlen($password) < 8) {
            $this->error('Le mot de passe doit contenir au moins 8 caractères.');
            return self::FAILURE;
        }

        $user = User::updateOrCreate(
            ['email' => $email],
            [
                'name' => $name,
                'password' => Hash::make($password),
                'email_verified_at' => now(),
            ]
        );

        $this->info("Administrateur configuré avec succès : {$user->email}");

        return self::SUCCESS;
    }
}
