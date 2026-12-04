<?php

namespace App\Http\Controllers;

use App\Models\Manga;
use App\Models\Quote;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function mangaIndex(Request $request)
    {
        $user = auth()->user();
        $hasCatalogs = $user && $user->role !== 'admin';
        return view('catalog-manga', [
            'mangas' => $this->search(
                Manga::query()->with(['alterNames', 'genres', 'catalogs']),
                $request, ['name', 'alterNames.alterName']
            )->orderBy('name')->get(),
            'catalogs' => $hasCatalogs ? $user->mangaCatalogs : null,
        ]);
    }

    public function quoteIndex(Request $request)
    {
        $user = auth()->user();
        $hasCatalogs = $user && $user->role !== 'admin';
        return view('catalog-quote', [
            'quotes' => $this->search(
                Quote::query()->with(['tags', 'manga', 'catalogs']),
                $request, ['text', 'heroName']
            )->orderByDesc('quoteId')->get(),
            'catalogs' => $hasCatalogs ? $user->quoteCatalogs : null,
        ]);
    }

    private function search($query, Request $request, array $fields)
    {
        $like = '%' . trim((string) $request->input('search')) . '%';

        return $query->where('status', 'approved')
            ->when($like !== '%%', fn ($q) => $this->applySearch($q, $like, $fields));
    }

    private function applySearch($query, string $like, array $fields)
    {
        $query->where(function ($q) use ($like, $fields) {
            foreach ($fields as $field) {
                if (str_contains($field, '.')) {
                    [$relation, $column] = explode('.', $field, 2);
                    $q->orWhereHas($relation, fn ($r) => $r->where($column, 'like', $like));
                } else {
                    $q->orWhere($field, 'like', $like);
                }
            }
        });
    }
}
