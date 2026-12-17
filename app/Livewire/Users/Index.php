<?php

namespace App\Livewire\Users;

use App\Models\User;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\View\View;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    #[Url(except: '')]
    public string $search = '';

    /**
     * @return LengthAwarePaginator<int, User>
     */
    #[Computed()]
    public function users(): LengthAwarePaginator
    {
        return User::withTrashed()
            ->search($this->search)
            ->orderBy('name')
            ->orderBy('email')
            ->orderBy('uniqueid')
            ->paginate();
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function mount(): void
    {
        $this->authorize('viewAny', User::class);
    }

    public function render(): View
    {
        return view('livewire.users.index');
    }
}
