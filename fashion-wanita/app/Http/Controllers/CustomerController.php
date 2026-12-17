<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CustomerController extends Controller
{
    public function index(Request $request): View
    {
        $customers = Customer::query()
            ->with('user')
            ->withCount('sales')
            ->withSum('sales', 'total_amount')
            ->when($request->filled('q'), function ($query) use ($request) {
                $search = trim($request->string('q')->toString());
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('customers.index', [
            'customers' => $customers,
            'customerCount' => Customer::count(),
            'customerSales' => Customer::has('sales')->count(),
            'availableAccounts' => User::query()->where('role', 'customer')->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $attributes = $this->validated($request);
        $attributes['email'] = isset($attributes['email']) ? mb_strtolower(trim($attributes['email'])) : null;

        Customer::create($attributes);

        return redirect()->route('customers.index')->with('success', 'Pelanggan berhasil ditambahkan.');
    }

    public function update(Request $request, Customer $customer): RedirectResponse
    {
        $attributes = $this->validated($request, $customer);
        $attributes['email'] = isset($attributes['email']) ? mb_strtolower(trim($attributes['email'])) : null;

        DB::transaction(function () use ($customer, $attributes) {
            $customer->update($attributes);

            if ($customer->user) {
                $customer->user->update([
                    'name' => $attributes['name'],
                    'email' => $attributes['email'],
                ]);
            }
        });

        return redirect()->route('customers.index')->with('success', 'Data pelanggan berhasil diperbarui.');
    }

    public function linkAccount(Request $request, Customer $customer): RedirectResponse
    {
        $attributes = $request->validate([
            'user_id' => ['required', 'integer', 'exists:users,id'],
        ]);
        $user = User::query()->whereKey($attributes['user_id'])->where('role', 'customer')->first();

        if (! $user) {
            return back()->withErrors(['user_id' => 'Pilih akun pelanggan yang valid.']);
        }

        if ($customer->user_id) {
            return back()->withErrors(['customer' => 'Data pelanggan ini sudah terhubung ke akun.']);
        }

        DB::transaction(function () use ($customer, $user) {
            $accountCustomer = $user->customer()->lockForUpdate()->first();

            if ($accountCustomer) {
                DB::table('sales')
                    ->where('customer_id', $customer->id)
                    ->update(['customer_id' => $accountCustomer->id]);

                $accountCustomer->update([
                    'phone' => $accountCustomer->phone ?: $customer->phone,
                    'address' => $accountCustomer->address ?: $customer->address,
                ]);
                $customer->delete();

                return;
            }

            if (Customer::query()->where('email', $user->email)->whereKeyNot($customer->id)->exists()) {
                return;
            }

            $customer->user()->associate($user);
            $customer->update([
                'name' => $user->name,
                'email' => $user->email,
            ]);
        });

        if (! $user->customer()->exists()) {
            return back()->withErrors(['user_id' => 'Akun tidak dapat dihubungkan karena emailnya sudah digunakan data pelanggan lain.']);
        }

        return redirect()->route('customers.index')->with('success', 'Akun pelanggan berhasil dihubungkan. Riwayat transaksi ikut disatukan.');
    }

    public function destroy(Customer $customer): RedirectResponse
    {
        if ($customer->user()->exists()) {
            return back()->withErrors(['customer' => 'Pelanggan ini memiliki akun. Akun tidak dapat dihapus dari daftar pelanggan.']);
        }

        $customer->delete();

        return redirect()->route('customers.index')->with('success', 'Pelanggan berhasil dihapus. Riwayat transaksi tetap tersimpan.');
    }

    private function validated(Request $request, ?Customer $customer = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'phone' => ['nullable', 'string', 'max:40'],
            'email' => [
                $customer?->user_id ? 'required' : 'nullable',
                'email',
                'max:150',
                Rule::unique('customers', 'email')->ignore($customer?->id),
                Rule::unique('users', 'email')->ignore($customer?->user_id),
            ],
            'address' => ['nullable', 'string', 'max:1200'],
        ]);
    }
}
