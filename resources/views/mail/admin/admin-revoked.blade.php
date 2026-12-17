<x-mail::message>
# {{ __('Admin rights revoked') }}

{{ __(':u has been revoked admin rights and can not manage anything now.', ['u' => $user->name]) }}

<x-mail::button :url="$url">
{{ __('Show user') }}
</x-mail::button>

{{ config('app.name') }}
</x-mail::message>
