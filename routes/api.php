<?php

use Illuminate\Support\Facades\Route;
use App\Models\Gallery;

Route::get('galleries', function () {
    return Gallery::with('category')->get();
});

Route::get('galleries/{gallery}', function (Gallery $gallery) {
    return $gallery->load('category');
}); 