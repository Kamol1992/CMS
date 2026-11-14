<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\HasUniqueFields;
use Illuminate\Support\Facades\Storage;
use Mews\Purifier\Casts\CleanHtml;
use App\Models\Section;

class Home extends Model
{
    use HasFactory , HasUniqueFields;

    protected $table = 'pages';

    protected $fillable = [
        'title',
        'content',
        'user_id',
        // 'excerpt',
        'status_id',
        'seo_title',
        'seo_description',
        'image',
        'image_alt',
        'is_home'
    ];
    protected $casts = [
        'content' => CleanHtml::class,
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

    public static function createFromRequest($request)
    {
        // return self::create([
        //     'title' => $request->input('title'),
        //     'content' => $request->input('content'),
        //     'user_id' => $request->user()->id,
        //     'excerpt' => $request->input('excerpt'),
        //     'status_id' => self::STATUS_DRAFT,
        //     'seo_title' => $request->input('seo_title'),
        //     'seo_description' => $request->input('seo_description'),
        //     'image' => $request->input('image'),
        //     'image_alt' => $request->input('image_alt'),
        //     'is_home' => true,
        // ]);

        $data = $request->validated();
        if($request->hasFile('image')){
            $filename = self::generateFilename($request->file('image'));
            $data['image'] = $request->file('image')->storeAs('home', $filename, 'public');
        }
        $data['is_home'] = 1;
        $data['content'] = $request->input('content');
        $data['user_id'] = auth()->id();
        return self::create($data);
    }

    public function updateFromRequest($request, $home)
    {
        $data = $request->validated();
        if($request->hasFile('image')){
            if($home->image){
                Storage::disk('public')->delete($home->image);
            }
            $filename = self::generateFilename($request->file('image'));
            $data['image'] = $request->file('image')->storeAs('home', $filename, 'public');
        }
        $data['is_home'] = 1;
        $home->update($data);
        return $home;
    }
}
