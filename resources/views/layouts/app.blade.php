<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $title ?? config('app.name') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @livewireStyles
    @fluxAppearance
</head>
<body class="min-h-screen bg-white dark:bg-zinc-800 antialiased">
    <flux:header container class="bg-zinc-50 dark:bg-zinc-900 border-b border-zinc-200 dark:border-zinc-700">
        <flux:sidebar.toggle class="lg:hidden" icon="bars-2" inset="left" />

        <flux:brand href="{{ route('welcome') }}" logo="{{ Vite::asset('resources/images/identity_red.png') }}" name="{{ config('app.name') }}" class="max-lg:hidden dark:hidden" />
        <flux:brand href="{{ route('welcome') }}" logo="{{ Vite::asset('resources/images/identity_white.png') }}" name="{{ config('app.name') }}" class="max-lg:hidden! hidden dark:flex" />

        @auth
        <flux:navbar class="-mb-px max-lg:hidden">
            <flux:navbar.item wire:navigate icon="home" href="{{ route('home') }}">{{ __('Home') }}</flux:navbar.item>
            <flux:navbar.item icon="inbox-stack" href="#">{{ __('Federations') }}</flux:navbar.item>
            <flux:navbar.item icon="document-text" href="#">{{ __('Entities') }}</flux:navbar.item>
            @can('viewAny', \App\Models\User::class)
            <flux:navbar.item wire:navigate icon="users" href="{{ route('users.index') }}" :current="request()->routeIs('users.*')">{{ __('Users') }}</flux:navbar.item>
            @endcan

            {{-- <flux:separator vertical variant="subtle" class="my-2"/>

            <flux:dropdown class="max-lg:hidden">
                <flux:navbar.item icon:trailing="chevron-down">Favorites</flux:navbar.item>

                <flux:navmenu>
                    <flux:navmenu.item href="#">Marketing site</flux:navmenu.item>
                    <flux:navmenu.item href="#">Android app</flux:navmenu.item>
                    <flux:navmenu.item href="#">Brand guidelines</flux:navmenu.item>
                </flux:navmenu>
            </flux:dropdown> --}}
        </flux:navbar>
        @endauth

        <flux:spacer />

        <flux:navbar class="me-4">
            {{-- <flux:navbar.item icon="magnifying-glass" href="#" label="Search" /> --}}
            @auth
            <flux:navbar.item wire:navigate class="max-lg:hidden" icon="cog-6-tooth" href="{{ route('users.show', auth()->user()) }}" label="Settings"/>
            @endauth
            <flux:navbar.item class="max-lg:hidden" icon="information-circle" href="mailto:info@eduid.cz" label="{{ __('Help') }}" />
        </flux:navbar>

        @auth
        <flux:dropdown position="top" align="start">
            <flux:profile initials="{{ auth()->user()->initials() }}"/>

            <flux:menu>
                <flux:menu.radio.group>
                    <flux:menu.radio checked>Olivia Martin</flux:menu.radio>
                    <flux:menu.radio>Truly Delta</flux:menu.radio>
                </flux:menu.radio.group>

                <flux:menu.separator />

                @production
                <flux:menu.item icon="arrow-right-start-on-rectangle">Logout</flux:menu.item>
                @endproduction
                
                @env('local')
                <flux:menu.item wire:navigate icon="arrow-right-start-on-rectangle" href="{{ route('local-logout') }}">Logout</flux:menu.item>
                @endenv
            </flux:menu>
        </flux:dropdown>
        @endauth
        @guest
            <flux:button variant="primary">{{ __('Login') }}</flux:button>
        @endguest
    </flux:header>

    <flux:sidebar sticky collapsible="mobile" class="lg:hidden bg-zinc-50 dark:bg-zinc-900 border-r border-zinc-200 dark:border-zinc-700">
        <flux:sidebar.header>
            <flux:sidebar.brand
                href="{{ route('welcome') }}"
                logo="{{ Vite::asset('resources/images/identity_red.png') }}"
                logo:dark="{{ Vite::asset('resources/images/identity_white.png') }}"
                name="{{ config('app.name') }}"
            />

            <flux:sidebar.collapse class="in-data-flux-sidebar-on-desktop:not-in-data-flux-sidebar-collapsed-desktop:-mr-2" />
        </flux:sidebar.header>

        @auth
        <flux:sidebar.nav>
            <flux:sidebar.item wire:navigate icon="home" href="{{ route('home') }}">{{ __('Home') }}</flux:sidebar.item>
            <flux:sidebar.item icon="inbox-stack" href="#">{{ __('Federations') }}</flux:sidebar.item>
            <flux:sidebar.item icon="document-text" href="#">{{ __('Entities') }}</flux:sidebar.item>
            @can('viewAny', \App\Models\User::class)
            <flux:sidebar.item wire:navigate icon="users" href="{{ route('users.index') }}" :current="request()->routeIs('users.*')">{{ __('Users') }}</flux:sidebar.item>
            @endcan

            {{-- <flux:sidebar.group expandable heading="Favorites" class="grid">
                <flux:sidebar.item href="#">Marketing site</flux:sidebar.item>
                <flux:sidebar.item href="#">Android app</flux:sidebar.item>
                <flux:sidebar.item href="#">Brand guidelines</flux:sidebar.item>
            </flux:sidebar.group> --}}
        </flux:sidebar.nav>
        @endauth

        <flux:sidebar.spacer />

        <flux:sidebar.nav>
            @auth
            <flux:sidebar.item wire:navigate icon="cog-6-tooth" href="{{ route('users.show', auth()->user()) }}">Settings</flux:sidebar.item>
            @endauth
            <flux:sidebar.item icon="information-circle" href="mailto:info@eduid.cz">{{ __('Help') }}</flux:sidebar.item>
        </flux:sidebar.nav>
    </flux:sidebar>

    <flux:main container>
        {{-- <flux:heading size="xl" level="1">Good afternoon, Olivia</flux:heading> --}}

        {{-- <flux:text class="mt-2 mb-6 text-base">Here's what's new today</flux:text> --}}

        {{-- <flux:separator variant="subtle" /> --}}
        {{ $slot }}
    </flux:main>

    @persist('toast')
        <flux:toast/>
    @endpersist

    @stack('scripts')

    @livewireScripts
    @fluxScripts
</body>
</html>
