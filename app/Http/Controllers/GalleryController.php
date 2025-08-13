<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Gallery;
use App\Models\Category;

class GalleryController extends Controller
{
    public function index()
    {
    $galleries = Gallery::with('category')->get();
    return view('galleries.index', compact('galleries'));
    }

    // fungsi lain: create, store, edit, update, destroy...
}
