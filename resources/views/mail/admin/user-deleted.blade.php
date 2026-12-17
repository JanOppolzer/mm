<x-mail::message>
# {{ __('User deleted') }}

{{ __(':u has been deleted and can not login anymore.', ['u' => $user->name]) }}

<x-mail::button :url="$url">
{{ __('Show user') }}
</x-mail::button>

{{ config('app.name') }}
</x-mail::message>
