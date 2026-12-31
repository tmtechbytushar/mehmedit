<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Models\Admin;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Validation\Rules\Password;

use function Laravel\Prompts\password;
use function Laravel\Prompts\text;

#[Signature('mehmedit:admin')]
#[Description('Create an admin account. The password is typed in, never passed as an argument.')]
class CreateAdmin extends Command
{
    public function handle(): int
    {
        $name = text('Name', required: true, validate: ['name' => 'max:120']);
        $email = text('Email', required: true, validate: ['email' => 'email|max:190|unique:admins,email']);
        $password = password('Password', hint: 'At least 12 characters, with letters and numbers', required: true, validate: ['password' => Password::min(12)->letters()->numbers()]);

        Admin::create(compact('name', 'email', 'password'));

        $this->components->info('Admin created. Sign in at '.url(config('app.admin_path')).' and set up two-factor login.');

        return self::SUCCESS;
    }
}
