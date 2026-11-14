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
                    'is_active' => true
                ]
            );

            if ($oldLogo?->value && $oldLogo->value !== $path) {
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
        Cache::forget('global_settings');
    }
}
