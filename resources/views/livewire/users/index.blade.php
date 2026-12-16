<x-main>

    <x-search placeholder="{{ __('Search users by name or email.') }}"/>

    @if ($this->users()->count())
    <flux:table :paginate="$this->users()">

        <flux:table.columns>
            <flux:table.column>{{ __('Name') }}</flux:table.column>
            <flux:table.column>{{ __('Email') }}</flux:table.column>
            <flux:table.column>{{ __('Status') }}</flux:table.column>
        </flux:table.columns>

        <flux:table.rows>
            @foreach ($this->users() as $user)
                <flux:table.row :key="$user->id"
                    class="hover:bg-zinc-100 dark:hover:bg-zinc-700">

                    <flux:table.cell class="p-0!">
                        <a wire:navigate href="{{ route('users.show', $user) }}"
                        class="flex h-14 items-center">
                            {{ $user->name }}
                        </a>
                    </flux:table.cell>
                    <flux:table.cell class="p-0!">
                        <a wire:navigate href="{{ route('users.show', $user) }}"
                        class="flex h-14 items-center">
                            {{ $user->email }}
                        </a>
                    </flux:table.cell>
                    <flux:table.cell class="p-0!">
                        <a wire:navigate href="{{ route('users.show', $user) }}"
                        class="flex h-14 items-center">
                            <x-status :active="!$user->trashed()"/>
                        </a>
                    </flux:table.cell>

                </flux:table.row>                
            @endforeach
        </flux:table.rows>

    </flux:table>
    @else
        <flux:heading>
            {{ __('No user found for ":s".', ['s' => $this->search]) }}
        </flux:heading>
    @endif

    @push('scripts')
    <script>
    document.addEventListener('keydown', (e) => {
        const isMac = navigator.platform.toUpperCase().includes('MAC');
        const modifier = isMac ? e.metaKey : e.ctrlKey;

        if (modifier && e.key.toLowerCase() === 'k') {
            e.preventDefault();

            const el = document.getElementById('search');
            if (el) {
                el.focus();
            }
        }
    });
    </script>
    @endpush
</x-main>
