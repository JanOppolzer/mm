<x-main>

    <x-users.navbar :$user/>

    <flux:heading size="lg">
        {{ $user->name }}
    </flux:heading>

    <div>
        <flux:subheading>{{ __('Email') }}</flux:subheading>
        <flux:subheading>
            <flux:link href="mailto:{{ $user->email }}">{{ $user->email }}</flux:link>
        </flux:subheading>
    </div>

    <div>
        <flux:subheading>{{__('Unique ID') }}</flux:subheading>
        <flux:subheading class="font-mono text-pink-500">
            {{ $user->uniqueid }}
        </flux:subheading>
    </div>

    <div>
        <flux:subheading>{{ __('Preferred language') }}</flux:subheading>
        <flux:subheading>{{ $user->locale->name }}</flux:subheading>
    </div>

</x-main>
