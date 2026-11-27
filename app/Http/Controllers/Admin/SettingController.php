<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function edit(): View
    {
        $settings = Setting::allMap();

        return view('admin.settings.edit', compact('settings'));
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'site_title' => ['required', 'string', 'max:100'],
            'phone' => ['nullable', 'string', 'max:50'],
            'address' => ['nullable', 'string', 'max:255'],
            'facebook_url' => ['nullable', 'string', 'max:255'],
            'instagram_url' => ['nullable', 'string', 'max:255'],
            'twitter_url' => ['nullable', 'string', 'max:255'],
            'hero_title' => ['required', 'string', 'max:150'],
            'hero_description' => ['nullable', 'string', 'max:500'],
            'hero_link_a_text' => ['nullable', 'string', 'max:60'],
            'hero_link_a_url' => ['nullable', 'string', 'max:255'],
            'hero_link_b_text' => ['nullable', 'string', 'max:60'],
            'hero_link_b_url' => ['nullable', 'string', 'max:255'],
        ], [
            'site_title.required' => 'El título de la tienda es obligatorio.',
            'hero_title.required' => 'El título del Hero es obligatorio.',
        ]);

        foreach (array_keys(Setting::defaults()) as $key) {
            Setting::setValue($key, $data[$key] ?? '');
        }

        return redirect()->route('admin.settings.edit')->with('success', 'Configuración actualizada.');
    }
}
