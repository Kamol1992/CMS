<?php

namespace App\Http\Controllers;

use App\Models\Baner;
use App\Http\Requests\BanerRequest;
use App\Models\Home;

class BanerController extends Controller
{



    public function redirectAfterSave()
    {
        $home = Home::where('is_home', 1)->first();
        if($home){
            return redirect()->route('panel.home.edit', $home)->with('success', 'Baner został zapisany!');
        }
        return redirect()->route('panel.home.create')->with('success', 'Baner został zapisany!');
    }
    public function store(BanerRequest $request)
    {
        $baner = Baner::createFromRequest($request);
        return $this->redirectAfterSave();
    }

    public function update(BanerRequest $request, Baner $baner)
    {
        $baner = Baner::updateFromRequest($request, $baner);
        return $this->redirectAfterSave();
    }
}
