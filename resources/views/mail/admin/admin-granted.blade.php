<x-mail::message>
# {{ __('Admin rights granted') }}

{{ __(':u has been granted admin rights and can manage everything now.', ['u' => $user->name]) }}

<x-mail::button :url="$url">
{{ __('Show user') }}
</x-mail::button>

{{ config('app.name') }}
</x-mail::message>
