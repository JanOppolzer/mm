<?php

use Livewire\Livewire;

it('renders successfully', function (): void {
    Livewire::test('users.show')
        ->assertStatus(200);
});
