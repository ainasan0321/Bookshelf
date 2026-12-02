<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;



class BookController extends Controller
{
    public function index(Request $request):View
    {
        $books = Book::all();

        return view('books.index', compact('books'));
    }
}
