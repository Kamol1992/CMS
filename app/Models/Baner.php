<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\HasUniqueFields;

class Baner extends Model
{
    use HasFactory, HasUniqueFields;

    protected $fillable = [
        'title',
        'subtitle',
        'description',
        'image',
        'button_text',
        'button_url',
        'order',
        'is_active',
    ];

    public static function createFromRequest($request)
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $filename = self::generateFilename($request->file('image'));
            $imagePath = $request->file('image')->storeAs('baners',$filename, 'public');
            $data['image'] = $imagePath;
        }

        return self::create($data);
    }

    public static function updateFromRequest($request, Baner $baner)
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $filename = self::generateFilename($request->file('image'));
            $imagePath = $request->file('image')->storeAs('baners',$filename, 'public');
            $data['image'] = $imagePath;
        }

        $baner->update($data);
        return $baner;
    }
}


