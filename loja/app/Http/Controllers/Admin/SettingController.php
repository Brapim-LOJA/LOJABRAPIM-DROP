<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function edit()
    {
        return view('admin.settings', ['s' => Setting::all_cached()]);
    }

    public function update(Request $request)
    {
        $hex = ['nullable', 'regex:/^#[0-9A-Fa-f]{6}$/'];

        $data = $request->validate([
            'store_name' => ['required', 'string', 'max:80'],
            'store_tagline' => ['nullable', 'string', 'max:150'],
            'store_mission' => ['nullable', 'string', 'max:500'],
            'color_primary' => $hex,
            'color_secondary' => $hex,
            'topbar_1' => ['nullable', 'string', 'max:120'],
            'topbar_2' => ['nullable', 'string', 'max:120'],
            'promo_1' => ['nullable', 'string', 'max:120'],
            'promo_2' => ['nullable', 'string', 'max:120'],
            'hero_title' => ['nullable', 'string', 'max:120'],
            'hero_subtitle' => ['nullable', 'string', 'max:250'],
            'instagram_url' => ['nullable', 'url', 'max:200'],
            'whatsapp_number' => ['nullable', 'string', 'max:20'],
            'contact_email' => ['nullable', 'email', 'max:150'],
            'cnpj' => ['nullable', 'string', 'max:20'],
            'free_shipping_min' => ['required', 'numeric', 'min:0'],
            'shipping_flat' => ['required', 'numeric', 'min:0'],
            'pix_discount' => ['required', 'numeric', 'between:0,50'],
            'pix_key' => ['nullable', 'string', 'max:150'],
            'logo_file' => ['nullable', 'image', 'max:2048'],
            'hero_file' => ['nullable', 'image', 'max:4096'],
        ]);

        if ($request->hasFile('logo_file')) {
            $data['logo'] = $request->file('logo_file')->store('settings', 'public');
        }
        if ($request->hasFile('hero_file')) {
            $data['hero_image'] = $request->file('hero_file')->store('settings', 'public');
        }
        unset($data['logo_file'], $data['hero_file']);

        Setting::put($data);

        return back()->with('success', 'Configurações salvas.');
    }
}
