<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function create(): View
    {
        return view('auth.login', [
            'setupMode' => false,
            'needsSetup' => ! User::query()->where('role', 'owner')->exists(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);
        $credentials['email'] = mb_strtolower(trim($credentials['email']));

        if (! Auth::attempt($credentials + ['role' => 'owner'], $request->boolean('remember'))) {
            return back()
                ->withErrors(['email' => 'Email atau kata sandi Owner tidak sesuai.'])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'));
    }

    public function setup(): View|RedirectResponse
    {
        if (User::query()->where('role', 'owner')->exists()) {
            return redirect()->route('login');
        }

        return view('auth.login', [
            'setupMode' => true,
            'needsSetup' => true,
        ]);
    }

    public function storeSetup(Request $request): RedirectResponse
    {
        if (User::query()->where('role', 'owner')->exists()) {
            return redirect()->route('login');
        }

        $attributes = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:10', 'confirmed'],
        ]);
        $attributes['email'] = mb_strtolower(trim($attributes['email']));

        $user = User::create($attributes + ['role' => 'owner']);
        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('dashboard');
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
