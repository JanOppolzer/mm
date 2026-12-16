<flux:navbar>

    <flux:navbar.item
        wire:navigate
        href="{{ route('users.show', $user) }}"
    >{{ __('Profile') }}</flux:navbar.item>

    <flux:navbar.item
        wire:navigate
        href="{{ route('users.federations', $user) }}"
    >{{ __('Federations') }}</flux:navbar.item>

    <flux:navbar.item
        wire:navigate
        href="{{ route('users.entities', $user) }}"
    >{{ __('Entities') }}</flux:navbar.item>

</flux:navbar>