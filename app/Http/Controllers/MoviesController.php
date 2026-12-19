<?php

namespace App\Http\Controllers;

use App\Http\Requests\MovieStoreRequest;
use App\Models\Actor;
use App\Models\Movie;
use Illuminate\Http\Request;
use Storage;

class MoviesController extends Controller
{
    
    public function index()
    {
        $movies = Movie::paginate(4);
        $actors = Actor::all();
        return view('pages.home', compact('movies', 'actors'));
    }

    public function store(MovieStoreRequest $request)
    {
        $data = $request->validated();
        // 3 - handle image in my file system

        $data['image']->storeAs('public/movies', date('Y-m-d_H-i-s') . '_' . $data['image']->getClientOriginalName());

        // $storeImage = Storage::disk("public")->put("movies", $data['image']);
        


        $image = $data['image'];
        dd($image);
        // 2 - store data in movies table 
        // 4 - store actors in pivot table

        dd('store method called', $data );
    }

}
