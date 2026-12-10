<?php

namespace App\Http\Controllers;

use App\Http\Requests\HomeRequest;
use Illuminate\Http\Request;
use App\Models\Home;
use App\Models\Baner;
use App\Models\Post;
use App\Models\Section;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        // $this->middleware('auth')->except(['show']);
    }

    public function loadHomeData()
    {
        $home = Home::where('is_home', 1)->first();
        return [
            'home' => $home,
            'baner' => Baner::where('is_active', 1)->first(),
            'sections' => $home ? $home->sections()->where('is_active', 1)->with(['cards'])->orderBy('sort_order')->get() : collect(),
            'latestPosts' => Post::latest()->take(3)->get()
        ];
    }


    public function show(Home $home)
    {
        $data = $this->loadHomeData();
        return view('home', $data);
    }

    // public function index()
    // {
    //     $latestPosts = Post::query()->latest()->take(3)->get();
    //     return view('home', compact('latestPosts'));
    // }

    public function create()
    {
        $data = $this->loadHomeData();
        if($data['home']){
            return redirect()->route('panel.home.edit', $data);
        }
        else{
            return view('panel.home.create', $data);
        }
    }
    public function edit()
    {
        $data = $this->loadHomeData();
        return view('panel.home.edit', $data);
    }


    public function store(HomeRequest $request)
    {
        if(Home::where('is_home', 1)->exists()){
            return redirect()->route('panel.home.edit')->with('info', 'Strona główna już istnieje. Możesz ją edytować.');
        }

        $home = Home::createFromRequest($request);
        return redirect()->route('panel.home.edit', $home)->with('success', 'Strona główna została zapisana!');
    }

    public function update(HomeRequest $request, Home $home)
    {
        $home = Home::where('is_home', 1)->firstOrFail();
        $home->updateFromRequest($request, $home);
        return redirect()->route('panel.home.edit', $home)->with('success', 'Strona główna została zaktualizowana!');
    }

}
