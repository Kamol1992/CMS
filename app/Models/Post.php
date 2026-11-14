<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Traits\HasUniqueFields;
use App\Models\Section;

class Post extends Model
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
        'image_alt',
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
    public function sections()
    {
        return $this->morphMany(Section::class, 'sectionable')->orderBy('sort_order');
    }

    public function scopeActive($query)
    {
        return $query->where('status_id', '!=', self::STATUS_REMOVED);
    }

    public static function createFromRequest($request)
    {
        $data = $request->validated();
        if($request->hasFile('image')){
            $filename = self::generateFilename($request->file('image'));
            $data['image'] = $request->file('image')->storeAs('posts', $filename, 'public');
        }
        $data['title'] = self::generateUniqueTitle($data['title']);
        $data['user_id'] = auth()->id();
        $data['url'] = self::generateUniqueUrl($request->url ?: Str::slug($data['title']));
        $data['status_id'] = 1; // Default status
        return self::create($data);
    }

    public static function updateFromRequest($request, $post)
    {
        $data = $request->validated();
        if($request->hasFile('image')){
            if($post->image){
                Storage::disk('public')->delete($post->image);
            }
            $filename = self::generateFilename($request->file('image'));
            $data['image'] = $request->file('image')->storeAs('posts', $filename, 'public');
        }
        if(isset($data['title']) && $data['title'] !== $post->title){
            $data['title'] = self::generateUniqueTitle($data['title']);
        }
        if(isset($data['url']) && $data['url'] !== $post->url){
            $data['url'] = self::generateUniqueUrl($request->url ?: Str::slug($data['title']));
        }
        $post->update($data);
        return $post;
    }

    public function updateStatus($statusId)
    {
        return $this->update(['status_id' => $statusId]);
    }

    public static function getPaginatedPosts($perPage = 10)
    {
        return self::with(['user', 'status'])->latest()->paginate($perPage);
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
