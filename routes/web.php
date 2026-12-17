<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => response()->json([
    'name' => 'Kinotower REST API',
    'version' => 'v1',
    'base_url' => url('/api/v1'),
]));
