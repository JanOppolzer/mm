<x-main>

    <flux:heading size="lg">
        {{ $user->name }}
        <x-users.admin :$user/>
        <x-users.deleted :$user/>
    </flux:heading>

    <x-users.navbar :$user/>

    <div>
        <flux:heading>{{__('Unique ID') }}</flux:heading>
        <flux:subheading class="font-mono text-pink-500">
            {{ $user->uniqueid }}
        </flux:subheading>
    </div>

    <div>
        <flux:heading>{{ __('Email') }}</flux:heading>
        <flux:subheading>
            <flux:link href="mailto:{{ $user->email }}">{{ $user->email }}</flux:link>
        </flux:subheading>
    </div>

    <div>
        <flux:heading>{{ __('Preferred language') }}</flux:heading>
        <flux:select wire:model.live="locale" variant="listbox" size="sm" class="mt-2 w-40" :disabled="$user->isNot(Auth::user())">
            @foreach (\App\Enums\Locale::cases() as $locale)
                <flux:select.option value="{{ $locale->value }}">{{ $locale->name }}</flux:select.option>
            @endforeach
        </flux:select>
    </div>
    
    @can('delete', $this->user)
    <flux:separator variant="subtle"/>

    <flux:fieldset>

        <flux:legend>{{ __('Account status') }}</flux:legend>

        <flux:field variant="inline">
            <flux:switch
                wire:model.live="admin"
                align="left"
                label="{{ __('Admin') }}"
                description="{{ __('An admin can do everything.') }}"
            />
        </flux:field>

        <flux:field variant="inline">
            <flux:switch
                wire:model.live="deleted"
                align="left"
                label="{{ __('Deleted') }}"
                description="{{ __('A deleted user can not log in.') }}"
            />
        </flux:field>

    </flux:fieldset>
    @endcan

</x-main>
