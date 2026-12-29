<?php

namespace App\Console\Commands;

use App\Auth\Role;
use App\Auth\PasswordPolicy;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class ProvisionDeveloper extends Command
{
    protected $signature = 'dsms:provision-developer';
    protected $description = 'Provision an initial Developer account interactively (local environment only)';

    public function handle(): int
    {
        if (! app()->environment('local')) {
            $this->error('Initial provisioning is restricted to local development until production MFA and provisioning controls are implemented.');
            return self::FAILURE;
        }
        $name = trim((string) $this->ask('Full name'));
        $email = Str::lower(trim((string) $this->ask('Email address')));
        $password = (string) $this->secret('Password (at least 16 characters)');
        $confirmation = (string) $this->secret('Confirm password');
        $validator = Validator::make(compact('name', 'email', 'password'), [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:254', 'unique:users,email'],
            'password' => ['required', ...PasswordPolicy::rules(Role::Developer)],
        ]);
        if ($validator->fails() || $password !== $confirmation || strlen($password) > 72) {
            $this->error('Invalid account details or password confirmation. No account created.');
            return self::FAILURE;
        }
        if (! $this->confirm('Create and activate this privileged local Developer account?')) {
            return self::FAILURE;
        }
        DB::transaction(function () use ($name, $email, $password) {
            $user = User::create(compact('name', 'email', 'password'));
            $user->assignRole(Role::Developer->value);
            $user->forceFill(['is_active' => true])->save();
        });
        $this->info('Developer account created.');
        return self::SUCCESS;
    }
}
