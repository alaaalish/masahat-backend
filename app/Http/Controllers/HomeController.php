<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        return view('furnish.index');
    }

    public function about()
    {
        return view('furnish.about');
    }

    public function product ()
    {
        return view('furnish.products');
    }
    public function contact()
    {
        return view('furnish.contact');
    }
    public function testimonial()
    {
        return view('furnish.testimonials');
    }

}
