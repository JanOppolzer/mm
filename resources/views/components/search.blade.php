@php
    $ua = request()->userAgent() ?? '';

    $platform = match (true) {
        str_contains($ua, 'Macintosh') => 'Apple',
        str_contains($ua, 'iPhone') => 'Apple',
        str_contains($ua, 'iPad') => 'Apple',
        default => 'Other',
    };
@endphp

@if ($platform === 'Apple')
    <flux:input
        id="search"
        wire:model.live="search"
        icon="magnifying-glass"
        placeholder="{{ $placeholder }}"
        kbd="⌘K"
        clearable
    />
@else
    <flux:input
        id="search"
        wire:model.live="search"
        icon="magnifying-glass"
        placeholder="{{ $placeholder }}"
        kbd="Ctrl+K"
        clearable
    />
@endif