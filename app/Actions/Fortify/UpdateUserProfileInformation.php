<?php

declare(strict_types=1);

namespace App\Actions\Fortify;

use App\Models\User;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Laravel\Fortify\Contracts\UpdatesUserProfileInformation;

class UpdateUserProfileInformation implements UpdatesUserProfileInformation
{
    /** @param array<string, mixed> $input */
    public function update(User $user, array $input): void
    {
        $changesEmail = ($input['email'] ?? null) !== $user->email;

        // A stolen session alone must not be enough to take over the account.
        $data = Validator::make($input, [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'current_password' => $changesEmail ? ['required', 'string', 'current_password:web'] : ['nullable', 'string'],
        ])->validateWithBag('updateProfileInformation');

        $user->update(['name' => $data['name'], 'email' => $data['email']]);
    }
}
