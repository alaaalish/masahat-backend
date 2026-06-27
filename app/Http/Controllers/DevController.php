<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DevController extends Controller
{
    function info()
    {
        $dev = [
            'name' => 'Alaa Ali',
            'email' => 'ala@gmail.com',
            'phone' => 123456,
            'age' => 26,
        ];
        return $dev;
    }
}
