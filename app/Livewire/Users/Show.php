<?php

namespace App\Livewire\Users;

use App\Enums\Locale;
use App\Models\User;
use Flux\Flux;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Livewire\Attributes\Validate;
use Livewire\Component;

class Show extends Component
{
    public User $user;

    #[Validate('boolean')]
    public bool $admin;

    #[Validate('boolean')]
    public bool $deleted;

    public Locale $locale;

    private function updatingSelf(): bool
    {
        if ($this->user->id === Auth::id()) {
            Flux::toast(
                variant: 'danger',
                heading: __('Altering yourself.'),
                text: __('You can not alter yourself.'),
            );

            $this->mount();

            return true;
        }

        return false;
    }

    public function updatedAdmin(): void
    {
        $this->authorize('delete', $this->user);

        if ($this->updatingSelf()) {
            return;
        }

        $this->user->admin = $this->admin;
        $this->user->update();

        if ($this->user->wasChanged()) {
            Flux::toast(
                variant: 'success',
                heading: $this->user->admin
                    ? __('Admin rights granted.')
                    : __('Admin rights revoked.'),
                text: $this->user->admin
                    ? __(':u has been granted admin rights.', [
                        'u' => $this->user->name,
                    ])
                    : __(':u has been revoked admin rights.', [
                        'u' => $this->user->name,
                    ]),
            );
        }
    }

    public function updatedDeleted(): void
    {
        $this->authorize('delete', $this->user);

        if ($this->updatingSelf()) {
            return;
        }

        $this->deleted
            ? $this->user->delete()
            : $this->user->restore();

        Flux::toast(
            variant: 'success',
            heading: $this->user->trashed()
                ? __('User deleted')
                : __('User restored'),
            text: $this->user->trashed()
                ? __(':u can not log in anymore.', [
                    'u' => $this->user->name,
                ])
                : __(':u can log in now.', [
                    'u' => $this->user->name,
                ]),
        );
    }

    public function updatedLocale(): void
    {
        $this->authorize('update', $this->user);

        $this->user->update(['locale' => $this->locale]);

        Flux::toast(
            variant: 'success',
            heading: __('Jazyk změněn'),
            text: __('Váš preferovaný jazyk byl změněn.'),
        );

        $this->redirectRoute('users.show', $this->user, navigate: true);
    }

    public function mount(): void
    {
        $this->authorize('view', $this->user);

        $this->admin = $this->user->admin;
        $this->deleted = $this->user->trashed();
        $this->locale = $this->user->locale;
    }

    public function render(): View
    {
        return view('livewire.users.show');
    }
}
