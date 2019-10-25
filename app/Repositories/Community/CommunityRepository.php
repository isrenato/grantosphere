<?php

namespace App\Repositories\Community;

use App\Models\Community\Community;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class CommunityRepository
{
    protected $request;
    protected const LIMIT = 50;

    public function __construct(Request $request)
    {
        $this->request = $request;
    }

    public function index(){
        $basicCommunities = Community::with('region');
        foreach ($this->request->all() as $key => $value) {
            if (isset($value)) {
                switch ($key) {
                    case 'page':
                    case 'limit':
                        break;
                    case 'region_id':
                        $basicCommunities->where('region_id', $value);
                        break;
                    default:
                        if (Schema::hasColumn('communities', $key)) {
                            $basicCommunities
                                ->where($key, 'like', $value . "%");
                            break;
                        }
                };
            };
        };
        return $basicCommunities->latest('updated_at')->paginate(self::LIMIT);
    }

    public function store(): Community
    {
        $community = Community::create($this->request->all());
        $this->attachImages($community);
        return $community;
    }

    public function update($id): Community
    {
        $community = Community::findOrFail($id);
        $community->update($this->request->all());
        $this->attachImages($community);
        return $community;
    }

    protected function attachImages(Community $community): bool
    {
        if ($this->request->has('logo')) {
            $community->logo
                = md5($this->request->logo->getClientOriginalName())
                . '.'
                . $this->request->logo->getClientOriginalExtension();
            if ($this->request->has('oldLogo')) {
                File::delete(
                    storage_path('public/images/communities/' . $community->id . '/' . $community->oldLogo)
                );
            }
            Storage::disk('communities')
                ->put(
                    $community->id . '/' .
                    $community->logo, File::get($this->request->logo)
                );
            return $community->update();
        }
        return false;
    }
}
