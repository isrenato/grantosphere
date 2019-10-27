<?php

namespace App\Http\Controllers\Frontend\Favourite;

use App\Helpers\Helpers;
use App\Models\Community\Community;
use Illuminate\Contracts\Auth\Factory as AuthFactory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class FavouriteController extends Controller
{
    public function index()
    {

    }

    public function add(int $id): ?JsonResponse
    {
        Helpers::getUser()->communities_grants()->attach($id);
            return response()->json([
                'data' => view('frontend.parts.buttons.unlike', [
                    'grantId' => $id
                ])->render()
            ]);
    }

    public function remove(int $id): ?JsonResponse
    {
        if (Helpers::getUser()->communities_grants()->detach($id)) {
            return response()->json([
                'data' => view('frontend.parts.buttons.like', [
                    'grantId' => $id
                ])->render()
            ]);
        }
        return null;
    }
}
