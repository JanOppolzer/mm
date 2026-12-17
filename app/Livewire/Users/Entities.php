<?php

namespace App\Livewire\Users;

use App\Models\User;
use Illuminate\View\View;
use Livewire\Component;

class Entities extends Component
{
    public User $user;

    public function render(): View
    {
        return view('livewire.users.entities');
    }
}
