<?php

use Livewire\Livewire;

it('renders successfully', function (): void {
    Livewire::test('home')
        ->assertStatus(200);
});
