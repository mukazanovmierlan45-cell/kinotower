<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Category extends Model
{
    use HasFactory, SoftDeletes;

    public $timestamps = false;

    protected $fillable = ['name', 'parent_id'];

    // родительская категория
    public function parent()
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    // дочерние категории
    public function children()
    {
        return $this->hasMany(Category::class, 'parent_id');
    }

    public function films()
    {
        return $this->belongsToMany(Film::class, 'category_films');
    }
}
