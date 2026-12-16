<?php

use Livewire\Livewire;

it('renders successfully', function (): void {
    Livewire::test('users.federations')
        ->assertStatus(200);
});
