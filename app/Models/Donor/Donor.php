<?php

namespace App\Models\Donor;

use App\Models\Grant\Grant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Donor extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'image'
    ];

    public const GALLERY_PATH = 'public/images/donors/';

    public function grants(): HasMany
    {
        return $this->hasMany(Grant::class);
    }
}
