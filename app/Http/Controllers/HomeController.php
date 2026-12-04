<?php

namespace App\Http\Controllers;

use App\Models\Manga;
use App\Models\Quote;

class HomeController extends Controller
{
    public function index()
    {
        $mangas = Manga::where('status', 'approved')
            ->with(['alterNames', 'genres', 'catalogs'])
            ->orderByDesc('mangaId')
            ->take(16)
            ->get();

        $quotes = Quote::where('status', 'approved')
            ->with(['tags', 'manga', 'catalogs'])
            ->orderByDesc('quoteId')
            ->take(16)
            ->get();

        $user = auth()->user();
        $hasCatalogs = $user && $user->role !== 'admin';
        $mangaCatalogs = $hasCatalogs ? $user->mangaCatalogs : null;
        $quoteCatalogs = $hasCatalogs ? $user->quoteCatalogs : null;

        return view('home', compact('mangas', 'quotes', 'mangaCatalogs', 'quoteCatalogs'));
    }
}
