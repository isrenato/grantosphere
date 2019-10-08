<?php

namespace App\Http\Controllers\Frontend\Grant;

use App\Models\Grant\Grant;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class GrantController extends Controller
{
    public function index(?string $slug)
    {
        $grant = Grant::with([
            'donor',
            'categories_grants',
            'categories_grants.icoclass'
        ])
            ->where('deadline', '>', date('Y-m-d H:i:s'))
            ->whereSlug($slug)
            ->firstOrFail();
        return view('frontend.grant.index', [
            'grant' => $grant
        ]);
    }
}
