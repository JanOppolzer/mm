<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class LocalLoginController extends Controller
{
    public function login(Request $request): RedirectResponse
    {
        /** @var array{id: int} $validated */
        $validated = $request->validate(['id' => ['required', 'integer']]);

        $user = User::withTrashed()->findOrFail($validated['id']);
        $user->update(['login_at' => now()]);

        abort_if($user->trashed(), 403, __('Blocked account'));

        Auth::login($user);
        Session::regenerate();

        return redirect()->intended('home');
    }

    public function logout(): RedirectResponse
    {
        Auth::logout();
        Session::flush();

        return redirect('/');
    }
}
