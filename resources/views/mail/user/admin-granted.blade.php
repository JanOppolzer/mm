<x-mail::message>
# {{ __('Admin rights granted') }}

{{ __('You have been granted admin rights, so you can manage everything now.') }}

<x-mail::button :url="$url">
{{ __('Login') }}
</x-mail::button>

{{ config('app.name') }}
</x-mail::message>
