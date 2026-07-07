<?php

namespace App\Http\Controllers;

use App\Models\Medicine;

class HomeController extends Controller
{
    public function index()
    {
        $featured = Medicine::where('stock', '>', 0)->orderByDesc('id')->take(6)->get();

        return view('home', compact('featured'));
    }
}
