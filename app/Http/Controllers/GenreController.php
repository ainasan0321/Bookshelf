<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Genre;
use App\Models\Book;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class GenreController extends Controller
{
    public function index(Request $request): View
    {
        $genres = Genre::all();

        return view('genres.index', compact('genres'));
    }
}
