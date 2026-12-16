<div>
    <flux:heading size="lg">
        {{ __('Welcome to MetaMan application (short for Metadata Manager), a web application to manage SAML metadata for identity federations operated by Czech National Research and Education Network CESNET.') }}
    </flux:heading>

    @env('local')
    <form action="{{ route('local-login') }}" method="POST">
        @csrf
        <flux:card class="mt-10 md:w-sm mx-auto" body="inset" variant="soft">
            <flux:card.header>
                <flux:card.heading>Local Login</flux:card.heading>
                <flux:card.subheading>Choose user ID below to log in as the defined user</flux:card.subheading>
            </flux:card.header>

            <flux:card.body>
                <flux:input name="id" type="number" label="User ID" value="1"/>
            </flux:card.body>

            <flux:card.footer>
                <flux:button type="submit" variant="primary">Login</flux:button>
            </flux:card.footer>
        </flux:card>
    </form>
    @endenv
</div>
