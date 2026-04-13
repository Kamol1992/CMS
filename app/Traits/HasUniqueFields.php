<?php

namespace App\Traits;

use Illuminate\Support\Str;

trait HasUniqueFields
{
    public static function getPaginatedPages($perPage = 10)
    {
        return self::with(['user', 'status'])->latest()->paginate($perPage);
    }

    public static function generateFilename(\Illuminate\Http\UploadedFile $file)
    {
        $originalName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        $extension = $file->getClientOriginalExtension();
        return $originalName . '-' . time() . '.' . $extension;
    }

    public static function generateUniqueTitle($title)
    {
        $orgTitle = $title;
        $counter = 1;
        while (self::where('title', $title)->exists()) {
            $title = $orgTitle . '_' . $counter;
            $counter++;
        }
        return $title;
    }

    public static function generateUniqueUrl($url)
    {
        $orgUrl = $url;
        $counter = 1;
        while (self::where('url', $url)->exists()) {
            $url = $orgUrl . '-' . $counter;
            $counter++;
        }
        return $url;
    }

    public static function generateUrl($url)
    {
        $orgUrl = $url;
        $counter = 1;
        while (self::where('url', $url)->exists()) {
            $url = $orgUrl . '-' . $counter;
            $counter++;
        }
        return $url;
    }
}
