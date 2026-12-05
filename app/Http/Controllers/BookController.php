<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;
use App\Models\Genre;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;


class BookController extends Controller
{
    public function index(Request $request): View
    {
        $books = Book::all();

        return view('books.index', compact('books'));
    }

    public function create(): View
    {
        // ジャンルの名前を取得したい。
        $genres = Genre::orderby('name')->get();

        return view('books.create', compact('genres'));
    }

    public function store(Request $request): RedirectResponse
    {

        $book->genres()->attach($validated['genre_ids']);

        return redirect()->route('books.index')->with('success', '書籍を登録しました。');
    }
}
