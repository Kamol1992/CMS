<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Settings;
use App\Http\Requests\SettingsRequest;

class SettingsController extends Controller
{
    public function index()
    {
        $logo = Settings::where('key', 'logo')->first();
        $favicon = Settings::where('key', 'favicon')->first();
        return view('panel.settings.index', compact('logo', 'favicon'));
    }

    public function update(SettingsRequest $request)
    {
        Settings::saveAndUpdate($request);
        return redirect()->route('panel.settings.index')->with('success', 'Ustawienia zostały zaktualizowane!');
    }


}
