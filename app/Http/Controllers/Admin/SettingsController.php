<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    private array $keys = [
        'site_name',
        'contact_email',
        'contact_phone',
        'whatsapp',
        'address',
        'shipping_free_threshold',
        'shipping_flat_fee',
        'payment_provider',
        'payment_public_key',
        'payment_secret_key',
        'payment_mode',
    ];

    public function edit()
    {
        $settings = Setting::query()
            ->whereIn('key', $this->keys)
            ->pluck('value', 'key')
            ->toArray();

        return view('admin.settings.edit', [
            'settings' => $settings,
        ]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'site_name' => ['nullable', 'string'],
            'contact_email' => ['nullable', 'email'],
            'contact_phone' => ['nullable', 'string'],
            'whatsapp' => ['nullable', 'string'],
            'address' => ['nullable', 'string'],
            'shipping_free_threshold' => ['nullable', 'numeric', 'min:0'],
            'shipping_flat_fee' => ['nullable', 'numeric', 'min:0'],
            'payment_provider' => ['nullable', 'string'],
            'payment_public_key' => ['nullable', 'string'],
            'payment_secret_key' => ['nullable', 'string'],
            'payment_mode' => ['nullable', 'string'],
        ]);

        foreach ($this->keys as $key) {
            Setting::setValue($key, $data[$key] ?? null);
        }

        return redirect()->route('admin.settings.edit')->with('message', 'Ayarlar güncellendi.');
    }
}
