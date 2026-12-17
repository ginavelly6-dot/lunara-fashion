<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function index(): View
    {
        $settings = Setting::pluck('value', 'name');

        return view('settings.index', ['settings' => $settings]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'store_name' => ['required', 'string', 'max:150'],
            'store_address' => ['nullable', 'string', 'max:1200'],
            'store_phone' => ['nullable', 'string', 'max:40'],
            'currency' => ['required', 'in:IDR'],
            'tax_rate' => ['required', 'numeric', 'min:0', 'max:100'],
        ]);

        DB::transaction(function () use ($validated) {
            foreach ($validated as $name => $value) {
                Setting::updateOrCreate(['name' => $name], ['value' => (string) $value]);
            }
        });

        return redirect()->route('settings.index')->with('success', 'Pengaturan toko berhasil disimpan.');
    }
}
