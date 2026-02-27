<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Setting;

class AdminSettingsController extends Controller
{
    /**
     * The settings keys managed by this page.
     */
    private array $settingKeys = [
        'site_name',
        'contact_email',
        'contact_phone',
        'currency',
        'default_delivery_fee',
        'tax_rate',
        'maintenance_mode',
    ];

    /**
     * Display the settings form.
     */
    public function index()
    {
        $settings = [];
        foreach ($this->settingKeys as $key) {
            $settings[$key] = Setting::get($key, '');
        }

        return view('admin.settings.index', compact('settings'));
    }

    /**
     * Update all settings.
     */
    public function update(Request $request)
    {
        $request->validate([
            'site_name'            => 'nullable|string|max:255',
            'contact_email'        => 'nullable|email|max:255',
            'contact_phone'        => 'nullable|string|max:30',
            'currency'             => 'nullable|string|max:10',
            'default_delivery_fee' => 'nullable|numeric|min:0',
            'tax_rate'             => 'nullable|numeric|min:0|max:100',
            'maintenance_mode'     => 'nullable',
        ]);

        foreach ($this->settingKeys as $key) {
            if ($key === 'maintenance_mode') {
                Setting::set($key, $request->has($key) ? '1' : '0');
            } else {
                Setting::set($key, $request->input($key, ''));
            }
        }

        return back()->with('success', 'Settings updated successfully.');
    }
}
