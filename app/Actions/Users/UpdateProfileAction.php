<?php

namespace App\Actions\Users;

use App\DataTransferObjects\Users\ProfileData;
use App\Models\User;

class UpdateProfileAction
{
    public function __invoke(User $user, ProfileData $data): void
    {
        $user->update([
            'name' => $data->name,
            'email' => $data->email,
        ]);
    }
}
