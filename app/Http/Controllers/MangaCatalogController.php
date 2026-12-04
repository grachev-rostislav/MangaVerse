<?php

namespace App\Http\Controllers;

use App\Models\Manga;
use App\Models\MangaCatalog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class MangaCatalogController extends Controller
{
    public function index(Request $request)
    {
        $catalogs = auth()->user()->mangaCatalogs;

        $currentCatalog = $catalogs->firstWhere('catalogId', (int) $request->query('catalog'))
            ?? $catalogs->first();

        $mangas = collect();

        if ($currentCatalog) {
            $mangas = Manga::where('status', 'approved')
                ->with(['alterNames', 'genres'])
                ->whereHas('catalogs', fn ($c) => $c->where('manga_catalog.catalogId', $currentCatalog->catalogId))
                ->get();
        }

        return view('account-manga', compact('catalogs', 'mangas', 'currentCatalog'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'catalogName' => [
                'required', 'string', 'max:255',
                Rule::unique('manga_catalog', 'catalogName')
                    ->where(fn ($q) => $q->where('userId', Auth::id())),
            ],
        ]);

        Auth::user()->mangaCatalogs()->create($validated);

        return back()->with('status', 'Каталог создан');
    }

    public function update(Request $request, MangaCatalog $catalog)
    {
        $this->authorizeCatalog($catalog);

        $validated = $request->validate([
            'catalogName' => [
                'required', 'string', 'max:255',
                Rule::unique('manga_catalog', 'catalogName')
                    ->where(fn ($q) => $q->where('userId', Auth::id()))
                    ->ignore($catalog->catalogId, 'catalogId'),
            ],
        ]);

        $catalog->update($validated);

        return back()->with('status', 'Каталог переименован');
    }

    public function destroy(MangaCatalog $catalog)
    {
        $this->authorizeCatalog($catalog);

        $catalog->delete();

        return back()->with('status', 'Каталог удалён');
    }

    public function attachManga(MangaCatalog $catalog, Manga $manga)
    {
        $this->authorizeCatalog($catalog);

        if ($manga->status !== 'approved') {
            abort(404);
        }

        $catalog->mangas()->syncWithoutDetaching([$manga->mangaId]);

        return back()->with('status', 'Добавлено в каталог');
    }

    public function detachManga(MangaCatalog $catalog, Manga $manga)
    {
        $this->authorizeCatalog($catalog);

        $catalog->mangas()->detach($manga->mangaId);

        return back()->with('status', 'Убрано из каталога');
    }

    private function authorizeCatalog(MangaCatalog $catalog): void
    {
        if ($catalog->userId !== Auth::id()) {
            abort(403);
        }
    }
}
