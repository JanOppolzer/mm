<x-main>

    <flux:heading size="lg">
        {{ $user->name }}
        <x-users.admin :$user/>
        <x-users.deleted :$user/>
    </flux:heading>

    <x-users.navbar :$user/>

</x-main>
