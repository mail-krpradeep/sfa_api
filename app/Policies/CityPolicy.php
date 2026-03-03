<?php

namespace App\Policies;

use App\Models\User;
use App\Models\City;

class CityPolicy
{

    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, City $model): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, City $model): bool
    {
        return true;
    }

    public function delete(User $user, City $model): bool
    {
        return true;
    }

}
