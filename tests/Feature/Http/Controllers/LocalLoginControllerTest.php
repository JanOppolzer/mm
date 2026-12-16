<?php

use App\Http\Controllers\LocalLoginController;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;

uses(RefreshDatabase::class);

beforeEach(function (): void {
    Route::middleware('web')->post('/_test/local-login', [LocalLoginController::class, 'login']);
    Route::get('/_test/local-logout', [LocalLoginController::class, 'logout']);
});

it('logs in an existing user and redirects to the intended destination', function (): void {
    $user = User::factory()->create();

    $response = $this->post('/_test/local-login', ['id' => $user->id]);

    $response->assertRedirect('home');
    $this->assertAuthenticatedAs($user);
    expect($user->fresh()->login_at)->not->toBeNull();
});

it('requires an integer user id', function (): void {
    $this->post('/_test/local-login', ['id' => 'not-an-integer'])
        ->assertSessionHasErrors('id');

    $this->post('/_test/local-login')
        ->assertSessionHasErrors('id');

    $this->assertGuest();
});

it('returns not found when the user does not exist', function (): void {
    $this->post('/_test/local-login', ['id' => 999999])
        ->assertNotFound();

    $this->assertGuest();
});

it('blocks a soft-deleted user', function (): void {
    $user = User::factory()->create();
    $user->delete();

    $this->post('/_test/local-login', ['id' => $user->id])
        ->assertForbidden();

    $this->assertGuest();
});

it('logs out the authenticated user and redirects to the root', function (): void {
    $user = User::factory()->create();

    $response = $this->actingAs($user)
        ->get('/_test/local-logout');

    $response->assertRedirect('/');
    $this->assertGuest();
});
