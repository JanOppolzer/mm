<?php

use Livewire\Livewire;

it('renders successfully', function (): void {
    Livewire::test('welcome')
        ->assertStatus(200);
});
