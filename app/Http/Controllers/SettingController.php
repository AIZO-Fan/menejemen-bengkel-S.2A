<?php

namespace App\Http\Controllers;

use App\Models\WorkshopSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function index(): View
    {
        $setting = WorkshopSetting::current();

        return view('dashboard.settings.index', compact('setting'));
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'tagline' => ['nullable', 'string', 'max:200'],
            'description' => ['nullable', 'string', 'max:1000'],
            'address' => ['required', 'string', 'max:500'],
            'phone' => ['required', 'string', 'max:40'],
            'whatsapp' => ['required', 'string', 'max:40'],
            'email' => ['nullable', 'email', 'max:120'],
            'operating_hours' => ['required', 'string', 'max:120'],
        ]);

        $setting = WorkshopSetting::first();
        if ($setting) {
            $setting->update($validated);
        } else {
            WorkshopSetting::create($validated);
        }

        return back()->with('success', 'Pengaturan bengkel berhasil disimpan.');
    }
}
