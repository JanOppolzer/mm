<?php

namespace App\Observers;

use App\Mail\Admin\AdminGranted as AdminAdminGranted;
use App\Mail\Admin\AdminRevoked as AdminAdminRevoked;
use App\Mail\Admin\UserDeleted;
use App\Mail\Admin\UserRestored;
use App\Mail\User\AccountDeleted;
use App\Mail\User\AccountRestored;
use App\Mail\User\AdminGranted;
use App\Mail\User\AdminRevoked;
use App\Models\User;
use Illuminate\Support\Facades\Mail;

class UserObserver
{
    /**
     * Handle the User "updated" event.
     */
    public function updated(User $user): void
    {
        if (! $user->wasChanged('admin')) {
            return;
        }

        Mail::to($user)->queue(
            $user->admin ? new AdminGranted : new AdminRevoked
        );

        User::query()->admin()->except($user)->each(
            fn (User $admin) => Mail::to($admin)->queue(
                $user->admin
                    ? new AdminAdminGranted($user)
                    : new AdminAdminRevoked($user)
            )
        );
    }

    /**
     * Handle the User "deleted" event.
     */
    public function deleted(User $user): void
    {
        Mail::to($user)->queue(new AccountDeleted);

        User::query()->admin()->each(
            fn (User $admin) => Mail::to($admin)->queue(new UserDeleted($user))
        );
    }

    /**
     * Handle the User "restored" event.
     */
    public function restored(User $user): void
    {
        Mail::to($user)->queue(new AccountRestored);

        User::query()->admin()->each(
            fn (User $admin) => Mail::to($admin)->queue(new UserRestored($user))
        );
    }
}
