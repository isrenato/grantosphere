<?php

namespace App\Models\Grant;

use App\Models\Category\Category;
use App\Models\Donor\Donor;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Grant extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'image',
        'description',
        'active',
        'donor_id',
        'cost',
        'deadline',
        'source_link',
    ];

    public const GALLERY_PATH = 'public/images/grants/';

    public function donor(): BelongsTo
    {
        return $this->BelongsTo(Donor::class);
    }

    public function categories_grants(): BelongsToMany
    {
        return $this->belongsToMany(Category::class);
    }
}
