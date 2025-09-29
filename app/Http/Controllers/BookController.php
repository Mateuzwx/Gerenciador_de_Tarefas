<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class BookController extends Controller
{
    public function index(Request $request):View{
        return view('index');
    }

    public function create():View{
        return view('register');
    }
    public function show(string $isbn): View
    {
        return view('details');
}
}
