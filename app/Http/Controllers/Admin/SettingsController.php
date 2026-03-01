<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AppSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingsController extends Controller
{
    public function index()
    {
        $settings = AppSetting::all()->pluck('value', 'key');
        
        $themes = [
            'default' => 'Olive Leaf (Default)',
            'molten-lava' => 'Molten Lava',
            'thistle' => 'Thistle',
            'tea-green' => 'Tea Green',
            'sky-blue' => 'Sky Blue',
            'eggshell' => 'Eggshell',
            'strawberry-red' => 'Strawberry Red',
            'dark-cyan' => 'Dark Cyan',
            'deep-space-blue' => 'Deep Space Blue',
            'honey-bronze' => 'Honey Bronze',
        ];

        return view('admin.settings.index', compact('settings', 'themes'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'app_name' => 'required|string|max:255',
            'app_address' => 'nullable|string|max:255',
            'app_description' => 'nullable|string',
            'app_logo' => 'nullable|image|max:2048',
            'app_theme' => 'required|string',
        ]);

        $settings = $request->except(['_token', 'app_logo']);

        foreach ($settings as $key => $value) {
            AppSetting::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        if ($request->hasFile('app_logo')) {
            $path = $request->file('app_logo')->store('settings', 'public');
            AppSetting::updateOrCreate(['key' => 'app_logo'], ['value' => $path]);
        }

        return redirect()->route('admin.settings.index')->with('success', 'Settings updated successfully.');
    }
}
