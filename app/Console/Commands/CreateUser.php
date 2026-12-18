<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Attributes\AsCommand;
use Illuminate\Console\Command;

use function Laravel\Prompts\password;
use function Laravel\Prompts\text;

#[AsCommand(name: 'user:create')]
class CreateUser extends Command
{
    protected $signature = 'user:create {--name=} {--email=} {--admin : Give the user admin access}';

    protected $description = 'Create (or update) a user account; prompts for the password';

    public function handle(): int
    {
        $name = $this->option('name') ?: text('Name', required: true);
        $email = $this->option('email') ?: text('Email', required: true, validate: fn ($v) => filter_var($v, FILTER_VALIDATE_EMAIL) ? null : 'Enter a valid email');
        $pass = password('Password (min 8 characters)', required: true, validate: fn ($v) => strlen($v) >= 8 ? null : 'At least 8 characters');

        $user = User::updateOrCreate(['email' => $email], [
            'name' => $name,
            'password' => $pass,
            'role' => $this->option('admin') ? 'admin' : 'member',
        ]);

        $this->info("Saved {$user->name} <{$user->email}> as {$user->role}.");

        return self::SUCCESS;
    }
}
