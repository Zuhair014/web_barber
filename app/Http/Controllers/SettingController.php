<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SettingController extends Controller
{
    public function index()
    {
        if (! Auth::check() || Auth::user()->role !== 'admin') {
            abort(403);
        }

        $setting = Setting::firstOrCreate([]);

        return view('admin.settings.index', compact('setting'));
    }

    public function update(Request $request)
    {
        if (! Auth::check() || Auth::user()->role !== 'admin') {
            abort(403);
        }

        $validated = $request->validate([
            'shop_name' => ['nullable', 'string', 'max:100'],
            'address' => ['nullable', 'string'],
            'whatsapp' => ['nullable', 'string', 'max:30'],
            'instagram' => ['nullable', 'string', 'max:100'],
            'open_time' => ['nullable', 'string'],
            'close_time' => ['nullable', 'string'],
        ]);

        $setting = Setting::firstOrCreate([]);
        $setting->update($validated);

        return back()->with('success', 'Pengaturan aplikasi berhasil diperbarui.');
    }
}
