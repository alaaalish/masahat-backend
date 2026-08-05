<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SiteController extends Controller
{
    public function index()
    {
        $name = "Ala";
        $age = 26;

        // var_dump(compact('name' , 'age'));
        // dd(compact('name', 'age'));
        //1
        // return view('front.index')
        //     ->with('name', $name)
        //     ->with('age', $age);

        //2
        //     return view('front.index', [
        //         'name' => $name,
        //         'age' => $age,
        //     ]);

        //3
        return view('front.index', compact('name', 'age'));
    }

    public function abge($name, $year)
    {
        // dd($name , $year);

        $years = date('Y') - $year;
        $months = $years * 12;
        $days = $years * 365;
        $hours = $years * 365 * 60;

        return view('front.age', compact('name', 'years', 'months', 'days', 'hours'));
        // dd($name, $years, $months, $days , $hours);
    }
}
