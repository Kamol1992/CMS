<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Traits\HasUniqueFields;

class Page extends Model
{
    use HasFactory, HasUniqueFields;

    protected $fillable = [
        'title',
        'content',
        'user_id',
        'url',
        'excerpt',
        'status_id',
        'seo_title',
        'seo_description',
        'image',
        'image_alt'
    ];

    const STATUS_DRAFT = 1;
    const STATUS_REMOVED = 2;
    const STATUS_PUBLISHED = 3;
    const STATUS_ARCHIVED = 4;

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function status()
    {
        return $this->belongsTo(Status::class);
    }

    public function scopeActive($query)
    {
        return $query->where('status_id', '!=', self::STATUS_REMOVED);
    }

    // public static function getPaginatedPages($perPage = 10)
    // {
    //     return self::with(['user', 'status'])->latest()->paginate($perPage);
    // }

    // public static function generateFilename(\Illuminate\Http\UploadedFile $file)
    // {
    //     $originalName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
    //     $extension = $file->getClientOriginalExtension();
    //     return $originalName . '-' . time() . '.' . $extension;
    // }

    // public static function generateUniqueTitle($title)
    // {
    //     $orgTitle = $title;
    //     $counter = 1;
    //     while (self::where('title', $title)->exists()) {
    //         $title = $orgTitle . '_' . $counter;
    //         $counter++;
    //     }
    //     return $title;
    // }

    // public static function generateUniqueUrl($url)
    // {
    //     $orgUrl = $url;
    //     $counter = 1;
    //     while (self::where('url', $url)->exists()) {
    //         $url = $orgUrl . '-' . $counter;
    //         $counter++;
    //     }
    //     return $url;
    // }

    // public static function generateUrl($url)
    // {
    //     $orgUrl = $url;
    //     $counter = 1;
    //     while (self::where('url', $url)->exists()) {
    //         $url = $orgUrl . '-' . $counter;
    //         $counter++;
    //     }
    //     return $url;
    // }

    public static function createFromRequest($request)
    {
        $data = $request->validated();
        if($request->hasFile('image')){
            $filename = self::generateFilename($request->file('image'));
            $data['image'] = $request->file('image')->storeAs('pages', $filename, 'public');
        }
        $data['title'] = self::generateUniqueTitle($data['title']);
        $data['user_id'] = auth()->id();
        $data['url'] = self::generateUniqueUrl($request->url ?: Str::slug($data['title']));
        $data['status_id'] = 1; // Default status
        return self::create($data);
    }

    public static function updateFromRequest($request, $page)
    {
        $data = $request->validated();
        if($request->hasFile('image')){
            if($page->image){
                Storage::disk('public')->delete($page->image);
            }
            $filname = self::generateFilename($request->file('image'));
            $data['image'] = $request->file('image')->storeAs('pages', $filname, 'public');
        }
        $data['title'] = self::generateUniqueTitle($data['title']);
        $data['url'] = self::generateUniqueUrl($request->url ?: Str::slug($data['title']));
        $page->update($data);
        return $page;
    }

    public function updateStatus($statusId)
    {
        return $this->update(['status_id' => $statusId]);
    }

    public function getRouteKeyName()
    {
        return 'url';
    }
    protected static function boot()
    {
        parent::boot();

        static::saving(function ($post){
            $post->url = $post->url ? Str::slug($post->url) : Str::slug($post->title);
        });
    }

}


