<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Sale;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CustomerAccountController extends Controller
{
    public function index(Request $request): View
    {
        $customer = $request->user()->customer()->firstOrFail();
        $sales = $customer->sales()
            ->with('items')
            ->latest('sold_at')
            ->paginate(10);

        return view('customer-account.index', compact('customer', 'sales'));
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $user = $request->user();
        $customer = $user->customer()->firstOrFail();
        $request->merge(['email' => mb_strtolower(trim((string) $request->input('email')))]);

        $attributes = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => [
                'required',
                'email',
                'max:150',
                Rule::unique('users', 'email')->ignore($user->id),
                Rule::unique('customers', 'email')->ignore($customer->id),
            ],
            'phone' => ['nullable', 'string', 'max:40'],
            'address' => ['nullable', 'string', 'max:1200'],
        ]);

        DB::transaction(function () use ($attributes, $customer, $user) {
            $customer->update($attributes);
            $user->update([
                'name' => $attributes['name'],
                'email' => $attributes['email'],
            ]);
        });

        return redirect()->route('customer.account')->with('success', 'Profil berhasil diperbarui.');
    }

    public function showSale(Request $request, Sale $sale): View
    {
        $customer = $request->user()->customer()->firstOrFail();
        abort_unless((int) $sale->customer_id === (int) $customer->id, 404);

        return view('customer-account.sale', [
            'sale' => $sale->load('items'),
        ]);
    }
}
