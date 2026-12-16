@props(['active' => false])

@php
    $color = $active ? 'green' : 'red';
@endphp

<flux:badge size="sm" color="{{ $color }}">
    @if ($active)
        {{ __('Active') }}
    @else
        {{ __('Deleted') }}
    @endif
</flux:badge>