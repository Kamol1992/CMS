<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Settings;
use App\Http\Requests\SettingsRequest;
use Illuminate\Support\Facades\Storage;

class SettingsController extends Controller
{
    public function index()
    {
        $logo = Settings::where('key', 'logo')->first();
        $favicon = Settings::where('key', 'favicon')->first();
        $main = Settings::where('key', 'main')->first();
        $nav = Settings::where('key', 'nav')->first();
        $footer = Settings::where('key', 'footer')->first();
        $fonts = $this->fonts();
        return view('panel.settings.index', compact('logo', 'favicon', 'main', 'nav', 'footer', 'fonts'));
    }

    public function update(SettingsRequest $request)
    {
        if($request->filled('remove_image'))
        {
            $key = $request->remove_image;
            $settings = Settings::where('key', $key)->first();
            if ($settings && $settings->value) {
                Storage::disk('public')->delete($settings->value);
                $settings->delete();
                $settings->update([
                'value' => null
                ]);
            }
            return redirect()->route('panel.settings.index')->with('success', 'Logo zostało usunięte!');
        }
        Settings::saveAndUpdate($request);
        return redirect()->route('panel.settings.index')->with('success', 'Ustawienia zostały zaktualizowane!');
    }

    public function fonts()
    {
        return [
            'font_families' => [
                    // Systemowe sans-serif
                    'Arial, sans-serif' => 'Arial',
                    "'Segoe UI', sans-serif" => 'Segoe UI',
                    "'Helvetica Neue', sans-serif" => 'Helvetica Neue',
                    'Helvetica, sans-serif' => 'Helvetica',
                    'Tahoma, sans-serif' => 'Tahoma',
                    'Verdana, sans-serif' => 'Verdana',
                    'Geneva, sans-serif' => 'Geneva',
                    "'Trebuchet MS', sans-serif" => 'Trebuchet MS',

                    // Popularne Google Fonts
                    "'Roboto', sans-serif" => 'Roboto',
                    "'Open Sans', sans-serif" => 'Open Sans',
                    "'Lato', sans-serif" => 'Lato',
                    "'Montserrat', sans-serif" => 'Montserrat',
                    "'Poppins', sans-serif" => 'Poppins',
                    "'Nunito', sans-serif" => 'Nunito',
                    "'Nunito Sans', sans-serif" => 'Nunito Sans',
                    "'Inter', sans-serif" => 'Inter',
                    "'Source Sans 3', sans-serif" => 'Source Sans 3',
                    "'Work Sans', sans-serif" => 'Work Sans',
                    "'DM Sans', sans-serif" => 'DM Sans',
                    "'Rubik', sans-serif" => 'Rubik',
                    "'Mulish', sans-serif" => 'Mulish',
                    "'Manrope', sans-serif" => 'Manrope',
                    "'Ubuntu', sans-serif" => 'Ubuntu',
                    "'Figtree', sans-serif" => 'Figtree',
                    "'Outfit', sans-serif" => 'Outfit',
                    "'Plus Jakarta Sans', sans-serif" => 'Plus Jakarta Sans',

                    // Serif
                    'Georgia, serif' => 'Georgia',
                    "'Times New Roman', serif" => 'Times New Roman',
                    "'Merriweather', serif" => 'Merriweather',
                    "'Playfair Display', serif" => 'Playfair Display',
                    "'PT Serif', serif" => 'PT Serif',
                    "'Libre Baskerville', serif" => 'Libre Baskerville',
                    "'Lora', serif" => 'Lora',

                    // Monospace
                    "'Courier New', monospace" => 'Courier New',
                    "'Roboto Mono', monospace" => 'Roboto Mono',
                    "'Fira Code', monospace" => 'Fira Code',
                    "'JetBrains Mono', monospace" => 'JetBrains Mono',
                ],
        ];
    }
}
