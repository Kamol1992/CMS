<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Section extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'type',
        'title',
        'subtitle',
        'content',
        'settings',
        'styles',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'settings' => 'array',
        'styles' => 'array',
        'is_active' => 'boolean'
    ];

    public function sectionable()
    {
        return $this->morphTo();
    }

    public function cards()
    {
        return $this->hasMany(SectionCard::class)->orderBy('sort_order');
    }

    /*
    |--------------------------------------------------------------------------
    | TWORZENIE SEKCJI
    |--------------------------------------------------------------------------
    */

    /**
     * Tworzenie sekcji dla Page, Home lub Post.
     */
    public static function createSection(array $data, string $ownerType, int $ownerId): Section
    {
        $models = [
            'page' => Page::class,
            'home' => Home::class,
            'post' => Post::class,
        ];

        abort_unless(array_key_exists($ownerType, $models), 404);

        $owner = $models[$ownerType]::findOrFail($ownerId);

        return $owner->sections()->create([
            'name' => $data['name'],
            'type' => $data['type'],
            'title' => $data['title'] ?? null,
            'sort_order' => ($owner->sections()->max('sort_order') ?? -1) + 1,
            'is_active' => true,
        ]);
    }

    public static function removeSection($section)
    {
        // Usuwamy wszystkie karty sekcji i ich zdjęcia.
        foreach ($section->cards as $card) {
            if ($card->image_path) {
                Storage::disk('public')->delete($card->image_path);
            }
            $card->delete();
        }
        // Usuwamy zdjęcie tła sekcji.
        if (!empty($section->styles['background_image'])) {
            Storage::disk('public')->delete($section->styles['background_image']);
        }
        // Usuwamy samą sekcję.
        return $section->delete();
    }


}
