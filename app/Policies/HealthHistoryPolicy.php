<?php

namespace App\Policies;

use App\Models\HealthHistory;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class HealthHistoryPolicy
{
    public function view(User $user, HealthHistory $healthHistory)
    {
        return $user->id === $healthHistory->user_id;
    }

    public function update(User $user, HealthHistory $healthHistory)
    {
        return $user->id === $healthHistory->user_id;
    }

    public function delete(User $user, HealthHistory $healthHistory)
    {
        return $user->id === $healthHistory->user_id;
    }
}