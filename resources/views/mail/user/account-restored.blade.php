<x-mail::message>
# {{ __('Account restored') }}

{{ __('Your account has been restored and you can login now.') }}

<x-mail::button :url="$url">
{{ __('Login') }}
</x-mail::button>

{{ config('app.name') }}
</x-mail::message>
