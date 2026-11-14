<?php

namespace App\Http\Controllers;

use App\Http\Requests\HomeRequest;
use Illuminate\Http\Request;
use App\Models\Home;
use App\Models\Baner;
use App\Models\Post;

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
        return [
            'home' => Home::where('is_home', 1)->first(),
            'baner' => Baner::where('is_active', 1)->first(),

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
