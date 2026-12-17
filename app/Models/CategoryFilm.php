<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class CategoryFilm extends Pivot
{
    protected $table = 'categories_films';

    public $incrementing = true;

    public $timestamps = false;
}
