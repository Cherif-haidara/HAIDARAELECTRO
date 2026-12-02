<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class CreateAdminUser extends Command
{
    protected $signature = 'app:admin-create';

    protected $description = 'Créer le premier compte administrateur';

    public function handle(): int
    {
        $name = trim((string) $this->ask('Nom de l’administrateur'));
        $email = strtolower(trim((string) $this->ask('Adresse e-mail')));

        if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->error('Nom ou adresse e-mail invalide.');
            return self::FAILURE;
        }

        if (User::where('email', $email)->exists()) {
            $this->error('Cette adresse e-mail est déjà utilisée.');
            return self::FAILURE;
        }

        $password = (string) $this->ask('Mot de passe (12 caractères minimum)');
        $confirmation = (string) $this->ask('Confirmer le mot de passe');

        if (strlen($password) < 12 || !hash_equals($password, $confirmation)) {
            $this->error('Mot de passe trop court ou confirmation incorrecte.');
            return self::FAILURE;
        }

        User::create([
            'name' => $name,
            'email' => $email,
            'password' => $password,
            'is_admin' => true,
        ]);

        $this->info('Compte administrateur créé avec succès.');

        return self::SUCCESS;
    }
}
