<?php

namespace App\GraphQL\Queries;

use App\Models\User;
use Illuminate\Support\Facades\Auth;

class UserQuery
{
    public function me(): ?User
    {
        /** @var User|null $user */
        $user = Auth::user();

        return $user;
    }
}
