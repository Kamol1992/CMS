<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Session;
use Illuminate\Http\RedirectResponse;

class LanguageController extends Controller
{
    public function change($locale): RedirectResponse
    {
        Session::put('locale', $locale);
        return redirect()->back();
    }
}

