@if ($user->admin)
<flux:badge {{ $attributes->merge(['class' => 'ml-2']) }} color="blue">
    {{ __('Admin') }}
</flux:badge>
@endif
