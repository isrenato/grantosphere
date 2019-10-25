<?php

namespace App\Models\Community;

use App\Helpers\Helpers;
use App\Models\Region\Region;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Community extends Model
{
    public const GALLERY_PATH = 'public/images/communities/';

    protected $fillable = [
        'title',
        'email',
        'head_full_name',
        'logo',
        'phone',
        'active',
        'region_id'
    ];

    public function region(): BelongsTo
    {
        return $this->belongsTo(Region::class);
    }

    public function getMenuThumbnailAttribute(): ?string
    {
        return Helpers::getImageCache(
            Storage::url(self::GALLERY_PATH . $this->id . "/" . $this->logo),
            100,
            100
        );
    }
}
