<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    public function index(Request $request)
    {
        $query = Gallery::active()->ordered();

        // Filter by category
        if ($request->has('category') && $request->category) {
            $query->where('category', $request->category);
        }

        $galleries = $query->paginate(12);

        $categories = Gallery::categories();

        return view('gallery.index', compact('galleries', 'categories'));
    }
}