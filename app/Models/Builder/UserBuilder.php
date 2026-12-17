<?php

namespace App\Models\Builder;

use App\Models\User;
use Illuminate\Database\Eloquent\Builder;

/** @extends Builder<User> */
class UserBuilder extends Builder
{
    public function search(?string $search): static
    {
        return $this
            ->where('name', 'LIKE', "%$search%")
            ->orWhere('uniqueid', 'LIKE', "%$search%")
            ->orWhere('email', 'LIKE', "%$search%")
            ->orWhere('emails', 'LIKE', "%$search%");
    }
}
