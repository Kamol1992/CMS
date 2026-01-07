<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Page;

class LandingController extends Controller
{
    public function show(Page $page)
    {
        return view('landing.show', compact('page'));
    }
}
