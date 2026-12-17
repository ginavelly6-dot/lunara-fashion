<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CustomerAuthController extends Controller
{
    public function login(): View
    {
        return view('customer-auth.form', ['mode' => 'login']);
    }

    public function register(): View
    {
        return view('customer-auth.form', ['mode' => 'register']);
    }

    public function storeLogin(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);
        $credentials['email'] = mb_strtolower(trim($credentials['email']));

        if (! Auth::attempt($credentials + ['role' => 'customer'], $request->boolean('remember'))) {
            return back()
                ->withErrors(['email' => 'Email atau kata sandi pelanggan tidak sesuai.'])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        return redirect()->intended(route('customer.account'));
    }

    public function storeRegistration(Request $request): RedirectResponse
    {
        $attributes = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:40'],
            'address' => ['nullable', 'string', 'max:1200'],
            'password' => ['required', 'string', 'min:10', 'confirmed'],
        ]);
        $attributes['email'] = mb_strtolower(trim($attributes['email']));

        $user = DB::transaction(function () use ($attributes) {
            $customer = Customer::query()
                ->where('email', $attributes['email'])
                ->lockForUpdate()
                ->first();

            if ($customer) {
                throw ValidationException::withMessages([
                    'email' => 'Email ini sudah tercatat di butik. Minta Owner memverifikasi dan menghubungkan akun agar riwayat lama tetap aman.',
                ]);
            }

            $user = User::create([
                'name' => $attributes['name'],
                'email' => $attributes['email'],
                'password' => $attributes['password'],
                'role' => 'customer',
            ]);

            $customer = Customer::create([
                'name' => $attributes['name'],
                'email' => $attributes['email'],
                'phone' => $attributes['phone'] ?? null,
                'address' => $attributes['address'] ?? null,
                'user_id' => $user->id,
            ]);

            return $user;
        });

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('customer.account')->with('success', 'Akun pelanggan berhasil dibuat.');
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('customer.login');
    }
}
