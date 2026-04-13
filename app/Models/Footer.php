<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\HasUniqueFields;

class Footer extends Model
{
    use HasFactory, HasUniqueFields;

    protected $fillable = [
        'title',
        'text',
        'image_path',
        'image_alt',
        'order',
        'is_active',
    ];

    public static function createFromRequest($request)
    {
        $data = $request->all();

        if ($request->hasFile('image_path')) {
            $filename = self::generateFilename($request->file('image_path'));
            $imagePath = $request->file('image_path')->storeAs('footers',$filename, 'public');
            $data['image_path'] = $imagePath;
            $data['is_active'] = 1; // Set is_active to true when creating a new footer with an image
            $data['order'] = 0; // Default order
        }

        return self::create($data);
    }

    public static function updateFromRequest($request, Footer $footer)
    {
        $data = $request->all();

        if ($request->hasFile('image_path')) {
            $filename = self::generateFilename($request->file('image_path'));
            $imagePath = $request->file('image_path')->storeAs('footers',$filename, 'public');
            $data['image_path'] = $imagePath;
        }

        $footer->update($data);
        return $footer;
    }

    public static function massCreateFromRequest($request)
    {
        foreach ($request->validated()['footer'] as $footerData) {

            // pomiń puste formularze
            if (
                empty($footerData['title']) &&
                empty($footerData['text']) &&
                empty($footerData['image_path'])
            ) {
                continue;
            }

            $singleRequest = new \Illuminate\Http\Request();
            $singleRequest->replace($footerData);

            if (isset($footerData['image_path']) &&
                $footerData['image_path'] instanceof \Illuminate\Http\UploadedFile) {

                $singleRequest->files->set('image_path', $footerData['image_path']);
            }

            self::createFromRequest($singleRequest);
        }
    }


    public static function massUpdateFromRequest($request)
    {
        foreach ($request->validated()['footer'] as $footerData) {

            $footer = Footer::find($footerData['id']);
            if (!$footer) {
                continue;
            }

            $singleRequest = new \Illuminate\Http\Request();
            $singleRequest->replace($footerData);

            if (isset($footerData['image_path']) &&
                $footerData['image_path'] instanceof \Illuminate\Http\UploadedFile) {

                $singleRequest->files->set('image_path', $footerData['image_path']);
            }

            self::updateFromRequest($singleRequest, $footer);
        }
    }

}
