<?php

namespace App\Models\Category;

use App\Models\Grant\Grant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Category extends Model
{
    protected $fillable = [
        'title',
        'slug'
    ];

    public function categories_grants(): BelongsToMany
    {
        return $this->belongsToMany(Grant::class);
    }
}
