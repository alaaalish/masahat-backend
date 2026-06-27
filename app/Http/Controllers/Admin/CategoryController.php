<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        // $categories = Category::all();
        $categroies = [
            [
                'id' => 1,
                'name' => 'Sport'
            ],
            [
                'id' => 2,
                'name' => 'Health'
            ],
            [
                'id' => 3,
                'name' => 'War'
            ],
            [
                'id' => 4,
                'name' => 'Action'
            ],
            [
                'id' => 5,
                'name' => 'Drama'
            ],
        ];
        // $dev_name = "Ala Shurafa";

        // return view('admin.categories.index')->with('categories', $categroies);

        return view('admin.categories.index', compact('categories'));
    }
}
