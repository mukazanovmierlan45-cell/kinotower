<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Film;
use App\Models\Review;
use App\Models\User;

class DashboardController extends Controller
{
    /**
     * Главная страница админки.
     */
    public function index()
    {
        $stats = [
            'films' => Film::count(),
            'categories' => Category::count(),
            'users' => User::count(),
            'reviews' => Review::count(),
        ];

        return view('admin.index', compact('stats'));
    }
}
