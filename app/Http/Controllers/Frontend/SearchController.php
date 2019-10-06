<?php

namespace App\Http\Controllers\Frontend;

use App\Models\Category\Category;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class SearchController extends Controller
{
    public function index()
    {
        return view('frontend.search.index', [
            'categories' => Category::orderBy('title')
                ->get()
                ->pluck('title', 'id')
        ]);
    }
}
