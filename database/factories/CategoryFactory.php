<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Model;
use App\Models\Category\Category;
use Faker\Generator as Faker;
use Illuminate\Support\Str;

$factory->define(Category::class, function (Faker $faker): array {
    $title = $faker->unique()->colorName;
    return [
        'title' => $title,
        'slug' => Str::slug($title),
    ];
});
