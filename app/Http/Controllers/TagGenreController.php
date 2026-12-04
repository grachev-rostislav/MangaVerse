<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tag;
use App\Models\Genre;

class TagGenreController extends Controller
{
    public function index()
    {
        return view('taxonomies', [
            'tags' => Tag::orderBy('tagName')->get(),
            'genres' => Genre::orderBy('genreName')->get(),
        ]);
    }

    public function storeTag(Request $request)
    {
        $data = $request->validate(['name' => 'required|string|max:50|unique:tag,tagName']);
        Tag::create(['tagName' => trim($data['name'])]);

        return back()->with('status', "Тег «{$data['name']}» добавлен");
    }

    public function destroyTag(Tag $tag)
    {
        $tag->delete();

        return back()->with('status', "Тег «{$tag->tagName}» удалён");
    }

    public function storeGenre(Request $request)
    {
        $data = $request->validate(['name' => 'required|string|max:50|unique:genre,genreName']);
        Genre::create(['genreName' => trim($data['name'])]);

        return back()->with('status', "Жанр «{$data['name']}» добавлен");
    }

    public function destroyGenre(Genre $genre)
    {
        $genre->delete();

        return back()->with('status', "Жанр «{$genre->genreName}» удалён");
    }
}
