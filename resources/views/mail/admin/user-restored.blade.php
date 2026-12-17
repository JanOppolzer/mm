<x-mail::message>
# {{ __('User restored') }}

{{ __(':u has been restored and can login now.', ['u' => $user->name]) }}

<x-mail::button :url="$url">
{{ __('Show user') }}
</x-mail::button>

{{ config('app.name') }}
</x-mail::message>
