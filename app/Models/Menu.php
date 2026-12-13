<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;
use App\Models\Page;
use App\Models\Post;

class Menu extends Model
{
    use HasFactory;
    protected $table = 'menu_items';

    protected $fillable = [
        'name',
        'url',
        'parent_id',
        'link_type_id',
        'page_id',
        'post_id',
        'order',
        'is_active'
    ];

    public function parent()
    {
        return $this->belongsTo(Menu::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(Menu::class, 'parent_id');
    }
    public function childrenRecursive()
    {
        return $this->children()->with('childrenRecursive');
    }

    private static function prepareData($request)
    {
        [$pageId, $postId, $url] = self::linkData($request);

        return [
            'name' => $request->input('name'),
            'link_type_id' => $request->input('link_type_id'),
            'page_id' => $pageId,
            'post_id' => $postId,
            'url' => $url,
            'parent_id' => $request->input('parent_id'),
            'order' => $request->input('order'),
            'is_active' => $request->input('is_active') ? 1 : 0,
        ];
    }

    private static function linkData($request)
    {
        $pageId = null;
        $postId = null;

        $url = match ((int) $request->input('link_type_id')) {
            1 => '/' .ltrim(Page::find($pageId = $request->input('page_id'))?->url, '/'),
            2 => '/blog/' .ltrim(Post::find($postId = $request->input('post_id'))?->url,'/'),
            3 => str_starts_with($request->input('custom_url'), 'http') ? $request->input('custom_url') : '/' .ltrim($request->input('custom_url'), '/'),
            default => null,
        };

        return [$pageId, $postId, $url];
    }

    public static function createFromRequest($request)
    {
        return self::create(self::prepareData($request));
    }



    public static function updateFromRequest($request, $menu)
    {
        return $menu->update(self::prepareData($request));

    }



    public function removePositionOnMenu() {
        $this->delete();
    }

    // public function link_type()
    // {
    //     return $this->belongsTo(link_type::class);
    // }
}
