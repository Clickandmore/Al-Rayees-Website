<?php

namespace App\Http\Controllers\site;

use App\Http\Controllers\Controller;

class HomeController extends Controller
{
    public function index()
    {
        return view('site.pages.home');
    }
}
