<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function home()
    {
        return view('website.home.home');
    }
    public function contact()
    {
        return view('website.home.contact');
    }
}
