<?php

namespace App\Policies;

use App\Models\Pet;
use App\Models\User;

class PetPolicy
{
    public function view(User $user, Pet $pet): bool
    {
        if ($user->role === 'user') {
            return true;
        }

        if ($user->role === 'admin') {
            return true;
        }

        return $user->role === 'shelter' && $pet->shelter_id === $user->id;
    }

    public function create(User $user): bool
    {
        return in_array($user->role, ['shelter', 'admin']);
    }

    public function update(User $user, Pet $pet): bool
    {
        if ($user->role === 'admin') {
            return true;
        }

        return $user->role === 'shelter' && $pet->shelter_id === $user->id;
    }

    public function delete(User $user, Pet $pet): bool
    {
        return $this->update($user, $pet);
    }
}