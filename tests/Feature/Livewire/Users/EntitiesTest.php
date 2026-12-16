<?php

use Livewire\Livewire;

it('renders successfully', function (): void {
    Livewire::test('users.entities')
        ->assertStatus(200);
});
