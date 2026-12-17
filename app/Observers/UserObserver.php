<?php

namespace App\Observers;

use App\Mail\Admin\UserDeleted;
use App\Mail\Admin\UserRestored;
use App\Mail\User\AccountDeleted;
use App\Mail\User\AccountRestored;
use App\Models\User;
use Illuminate\Support\Facades\Mail;

class UserObserver
{
    /**
     * Handle the User "created" event.
     */
    public function created(User $user): void
    {
        //
    }

    /**
     * Handle the User "updated" event.
     */
    public function updated(User $user): void
    {
        //
    }

    /**
     * Handle the User "deleted" event.
     */
    public function deleted(User $user): void
    {
        Mail::to($user)->queue(new AccountDeleted);

        User::query()
            ->admin()
            ->each(
                fn (User $admin) => Mail::to($admin)->queue(new UserDeleted($user))
            );
    }

    /**
     * Handle the User "restored" event.
     */
    public function restored(User $user): void
    {
        Mail::to($user)->queue(new AccountRestored);

        User::query()
            ->admin()
            ->each(
                fn (User $admin) => Mail::to($admin)->queue(new UserRestored($user))
            );
    }
}
