<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Cache;
use Illuminate\Database\Eloquent\Model;
use App\Traits\HasUniqueFields;

class Settings extends Model
{
    use HasFactory, HasUniqueFields;

    protected $fillable = [
        'settings_group_id',
        'key',
        'value',
        'type',
        'is_active',
        'styles',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'styles' => 'array',
    ];




    public function settingsGroup()
    {
        return $this->belongsTo(Settings_groups::class);
    }

    public static function saveAndUpdate($request)
    {
        if($request->hasFile('logo')){
            $logoGroup = Settings_groups::where('name', 'Logo')->first();
            if (!$logoGroup) {
                $logoGroup = Settings_groups::create(['name' => 'Logo']);
            }
            $filename = self::generateFilename($request->file('logo'));
            $path = $request->file('logo')->storeAs('settings', $filename, 'public');

            $oldLogo = self::where('key', 'logo')->first();

            self::updateOrCreate(
                ['key' => 'logo'],
                [
                    'settings_group_id' => $logoGroup->id,
                    'value' => $path,
                    'type' => 'image',
                    'is_active' => true,
                ]
            );
            if ($oldLogo?->value && $oldLogo->value !== $path)
            {
                Storage::disk('public')->delete($oldLogo->value);
            }
        }

        if($request->hasFile('favicon')){
            $faviconGroup = Settings_groups::where('name', 'Favicon')->first();
            if (!$faviconGroup) {
                $faviconGroup = Settings_groups::create(['name' => 'Favicon']);
            }
            $filename = self::generateFilename($request->file('favicon'));

            $oldFavicon = self::where('key', 'favicon')->first();

            $path = $request->file('favicon')->storeAs('settings', $filename, 'public');
            self::updateOrCreate(
                ['key' => 'favicon'],
                [
                    'settings_group_id' => $faviconGroup->id,
                    'value' => $path,
                    'type' => 'image',
                    'is_active' => true
                ]
            );

            if ($oldFavicon?->value && $oldFavicon->value !== $path) {
                Storage::disk('public')->delete($oldFavicon->value);
            }
        }

        if($request->hasFile('main_background_image')){
            $mainGroup = Settings_groups::where('name', 'Main')->first();
            if (!$mainGroup) {
                $mainGroup = Settings_groups::create(['name' => 'Main']);
            }
            $filename = self::generateFilename($request->file('main_background_image'));

            $oldMain = self::where('key', 'main')->first();

            $path = $request->file('main_background_image')->storeAs('settings', $filename, 'public');
            self::updateOrCreate(
                ['key' => 'main'],
                [
                    'settings_group_id' => $mainGroup->id,
                    'value' => $path,
                    'type' => 'image',
                    'is_active' => true
                ]
            );

            if ($oldMain?->value && $oldMain->value !== $path) {
                Storage::disk('public')->delete($oldMain->value);
            }
        }

        if($request->hasFile('nav_background_image')){
            $navGroup = Settings_groups::where('name', 'Nav')->first();
            if (!$navGroup) {
                $navGroup = Settings_groups::create(['name' => 'Nav']);
            }
            $filename = self::generateFilename($request->file('nav_background_image'));

            $oldNav = self::where('key', 'nav')->first();

            $path = $request->file('nav_background_image')->storeAs('settings', $filename, 'public');
            self::updateOrCreate(
                ['key' => 'nav'],
                [
                    'settings_group_id' => $navGroup->id,
                    'value' => $path,
                    'type' => 'image',
                    'is_active' => true
                ]
            );

            if ($oldNav?->value && $oldNav->value !== $path) {
                Storage::disk('public')->delete($oldNav->value);
            }
        }
        if($request->hasFile('footer_background_image')){
            $footerGroup = Settings_groups::where('name', 'Footer')->first();
            if (!$footerGroup) {
                $footerGroup = Settings_groups::create(['name' => 'Footer']);
            }
            $filename = self::generateFilename($request->file('footer_background_image'));

            $oldFooter = self::where('key', 'footer')->first();

            $path = $request->file('footer_background_image')->storeAs('settings', $filename, 'public');
            self::updateOrCreate(
                ['key' => 'footer'],
                [
                    'settings_group_id' => $footerGroup->id,
                    'value' => $path,
                    'type' => 'image',
                    'is_active' => true
                ]
            );

            if ($oldFooter?->value && $oldFooter->value !== $path) {
                Storage::disk('public')->delete($oldFooter->value);
            }
        }
        // logo styles
        $logo = self::where('key', 'logo')->first();
        if ($logo) {
            $styles = $logo->styles ?? [];
            $styles['width'] = $request->input('logo_size');
            $logo->update([
                'styles' => $styles,
            ]);
        }
        // Main, Nav, Footer Styles
        $sections = ['main', 'nav', 'footer'];
        foreach ($sections as $section) {
            $setting = self::where('key', $section)->first();
            if ($setting) {
                $styles = $setting->styles ?? [];
                $styles['background_color'] = $request->input("{$section}_background_color");
                $styles['font_color'] = $request->input("{$section}_font_color");
                $styles['font_size'] = $request->input("{$section}_font_size");
                $styles['font_family'] = $request->input("{$section}_font_family");
                $setting->update([
                    'styles' => $styles,
                ]);
            } else {
                $group = Settings_groups::where('name', ucfirst($section))->first();
                if (!$group) {
                    $group = Settings_groups::create(['name' => ucfirst($section)]);
                }
                self::create([
                    'settings_group_id' => $group->id,
                    'key' => $section,
                    'value' => '',
                    'type' => 'text',
                    'is_active' => true,
                    'styles' => [
                        'background_color' => $request->input("{$section}_background_color"),
                        'font_color' => $request->input("{$section}_font_color"),
                        'font_size' => $request->input("{$section}_font_size"),
                        'font_family' => $request->input("{$section}_font_family"),
                    ],
                ]);
            }
        }

        Cache::forget('global_settings');
    }

}
