<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Page;
use Symfony\Component\HttpKernel\HttpCache\Store;
use App\Http\Requests\StorePageRequest;
use App\Http\Requests\UpdatePageRequest;

class PageController extends Controller
{
    public function create()
    {
        return view('panel.pages.create');
    }

    public function edit(Page $page)
    {
        return view('panel.pages.edit', compact('page'));
    }

    public function index()
    {
        $pages = Page::active()->with(['user','status'])->latest()->paginate(10);
        return view('panel.pages.index', compact('pages'));
    }

    public function store(StorePageRequest $request)
    {
        $page = Page::createFromRequest($request);
        return redirect()->route('panel.page.edit', $page)->with('success', 'Strona została zapisana!');
    }

    public function update(UpdatePageRequest $request, Page $page)
    {
        $page = Page::updateFromRequest($request, $page);
        return redirect()->route('panel.page.edit', $page)->with('success', 'Strona została zaktualizowana!');
    }

    public function remove($id)
    {
        $page = Page::findOrfail($id);
        if($page->status_id === Page::STATUS_REMOVED){
            return redirect()->route('panel.page.index')->with('info',__('page.removed_page_info'));
        }
        $page->updateStatus(Page::STATUS_REMOVED);
        return redirect()->route('panel.page.index')->with('success', __('page.removed_success'));
    }

}
