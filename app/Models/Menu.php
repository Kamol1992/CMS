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

    public static function createFromRequest($request)
    {
        // $url = match ((int) $request->input('link_type_id')) {
        //     1 => $request->input('page_id'),
        //     2 => $request->input('post_id'),
        //     3 => $request->input('custom_url'),
        //     default => null,
        // };

        $pageId = null;
        $postId = null;
        $url = null;

        match ((int) $request->input('link_type_id')) {
        1 => [
            $pageId = $request->input('page_id'),
            $url = Page::find($pageId)?->url
        ],
        2 => [
            $postId = $request->input('post_id'),
            $url = Post::find($postId)?->url
        ],
        3 => $url = $request->input('custom_url'),
        default => null,
        };

        return self::create([
            'name' => $request->input('name'),
            'link_type_id' => $request->input('link_type_id'),
            'page_id' => $pageId,
            'post_id' => $postId,
            'url' => $url,
            'parent_id' => $request->input('parent_id'),
            'order' => $request->input('order'),
            'is_active' => $request->input('is_active') ? 1 : 0,
        ]);
    }



    public static function updateFromRequest($request, $menu)
    {
        $pageId = null;
        $postId = null;
        $url = null;

        match ((int) $request->input('link_type_id')) {
        1 => [
            $pageId = $request->input('page_id'),
            $url = Page::find($pageId)?->url
        ],
        2 => [
            $postId = $request->input('post_id'),
            $url = Post::find($postId)?->url
        ],
        3 => $url = $request->input('custom_url'),
        default => null,
        };

        $menu->update([
            'name' => $request->input('name'),
            'link_type_id' => $request->input('link_type_id'),
            'page_id' => $pageId,
            'post_id' => $postId,
            'url' => $url,
            'parent_id' => $request->input('parent_id'),
            'order' => $request->input('order'),
            'is_active' => $request->input('is_active') ? 1 : 0,
        ]);

        return $menu;
    }



    public function removePositionOnMenu() {
        $this->delete();
    }

    // public function link_type()
    // {
    //     return $this->belongsTo(link_type::class);
    // }
}
