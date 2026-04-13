<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Menu;
use App\Models\Page;
use App\Models\Post;
use App\Models\link_type;


class MenuController extends Controller
{
    public function create()
    {
        $pages = Page::select('id','title', 'url')->where('status_id', 1)->get();
        $posts = Post::select('id','title', 'url')->where('status_id', 1)->get();
        $menus = Menu::select('id','name', 'url')->where('is_active', 1)->get();
        $link_types = link_type::all();
        // $menu = Menu::whereNull('parent_id')->with('childrenRecursive')->get();
        $menu_items = Menu::whereNull('parent_id')->with('childrenRecursive')->orderBy('order')->get();
        return view('panel.menu.create', compact('pages', 'posts', 'menus', 'menu_items', 'link_types'));
    }

    public function edit()
    {
        return view('panel.menu.edit');
    }

    public function store(Request $request)
    {
        $menu = Menu::createFromRequest($request);
        return redirect()->route('panel.menu.create', $menu)->with('success', 'Element menu został dodany!');
    }

    public function show()
    {
        $menu_items = Menu::whereNull('parent_id')->with('childrenRecursive')->orderBy('order')->get();
        return view('partials.navbar', compact('menu_items'));
    }

    public function remove($id)
    {
        $menu = Menu::findOrFail($id);
        $menu->removePositionOnMenu();
        return redirect()->route('panel.menu.create')->with('success', 'Element menu został usunięty!');
    }

    public function update(Request $request, Menu $menu)
    {
        $menu = Menu::updateFromRequest($request, $menu);
        return redirect()->route('panel.menu.create', $menu)->with('success', 'Menu zostało zaktualizowane!');
    }
}
