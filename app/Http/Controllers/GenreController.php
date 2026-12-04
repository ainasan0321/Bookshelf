<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Genre;
use App\Models\Book;
use App\Http\Requests\genres\StoreGenreRequest;
use App\Http\Requests\genres\UpdateGenreRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;


class GenreController extends Controller
{
    public function index(): View
    {
        $genres = Genre::all();

        return view('genres.index', compact('genres'));
    }

    public function create(): View
    {
        return view('genres.create');
    }

    public function store(StoreGenreRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        Genre::create($validated);

        return redirect()->route('genres.index')->with('success', 'ジャンルを登録しました。');
    }

    public function show($genre): RedirectResponse
    {
        return redirect()->route('genres.show');
    }

    public function edit(Genre $genre): View
    {
        return view('genres.edit', compact('genre'));
    }

    public function update(UpdateGenreRequest $request, Genre $genre): RedirectResponse
    {
        $validated = $request->validated();

        $genre->update($validated);

        return redirect()->route('genres.index')->with('success', 'ジャンルを更新しました。');
    }

    public function destroy(Genre $genre): RedirectResponse
    {
        // 書籍に紐づいている場合、削除不可
        // もしジャンルが、本に紐づいていて、(その数が、0より多いなら)削除できないコメント
        // // if($genre->books()->count()>0){
        //     return redirect()->route('genres.index')->with('success', 'このジャンルは書籍に紐づいている為削除できません。');
        // }

        $genre->delete();

        return redirect()->route('genres.index')->with('success', 'ジャンルを削除しました。');
    }
}
