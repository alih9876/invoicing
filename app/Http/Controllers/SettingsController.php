<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Setting;
use App\Models\Province;

class SettingsController extends Controller
{
    public function index()
    {
        $sellarName = settings('sellar_name');
        // dd($sellarName);
        $provinces = Province::all();
        $settings = Setting::pluck('value', 'key')->toArray();
        return view('settings.index', compact('settings', 'provinces'));
    }

    public function update(Request $request)
    {
        $data = $request->only(['sellar_ntn', 'sellar_name', 'sellar_address', 'sellar_province','buyer_ntn','buyer_name','buyer_address','buyer_province']);

        foreach ($data as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        return redirect()->route('settings.index')->with('success', 'Settings updated successfully.');
    }
}