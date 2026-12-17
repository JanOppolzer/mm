@if ($user->trashed())
<flux:badge {{ $attributes->merge(['class' => 'ml-2']) }} color="red">
    {{ __('Deleted') }}
</flux:badge>
@endif
