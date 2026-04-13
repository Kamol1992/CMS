<?php

namespace App\Http\Controllers;

use App\Models\Footer;
use GuzzleHttp\Promise\Create;
use Illuminate\Http\Request;
use App\Http\Requests\FooterRequest;

class FooterController extends Controller
{
    public function create()
    {
        if (Footer::where('is_active', 1)->exists()) {
            $footer = Footer::where('is_active', 1)->first();
            return redirect()->route('panel.footer.edit', compact('footer'));
        }

        return view('panel.footer.create');
    }


    public function edit()
    {
        $footers = Footer::where('is_active', 1)->get();
        return view('panel.footer.edit', compact('footers'));
    }

    public function store(FooterRequest $request)
    {
        $footer = Footer::createFromRequest($request);
        return redirect()->route('panel.footer.edit', $footer)->with('success', 'Stopka została zapisana!');
    }

    public function storeMany(FooterRequest $request)
    {
        Footer::massCreateFromRequest($request);

        return redirect()
            ->route('panel.footer.edit')
            ->with('success', 'Stopki zostały utworzone!');
    }


    public function update(FooterRequest $request, Footer $footer)
    {
        $footer = Footer::updateFromRequest($request, $footer);
        return redirect()->route('panel.footer.edit', $footer)->with('success', 'Stopka została zaktualizowana!');
    }

    public function massUpdate(FooterRequest $request)
    {
        Footer::massUpdateFromRequest($request);
        return back()->with('success', 'Zaktualizowano wszystkie footery!');
    }
}
