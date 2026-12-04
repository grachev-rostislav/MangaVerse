<?php

namespace App\Http\Controllers;

use App\Models\Quote;
use App\Models\QuoteCatalog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class QuoteCatalogController extends Controller
{
    public function index(Request $request)
    {
        $catalogs = Auth::user()->quoteCatalogs()->withCount('quotes')->get();

        $currentCatalog = $catalogs->firstWhere('catalogId', (int) $request->query('catalog'))
            ?? $catalogs->first();

        $quotes = collect();

        if ($currentCatalog) {
            $quotes = Quote::where('status', 'approved')
                ->with(['tags', 'manga'])
                ->whereHas('catalogs', fn ($c) => $c->where('quote_catalog.catalogId', $currentCatalog->catalogId))
                ->get();
        }

        return view('account-quote', compact('catalogs', 'quotes', 'currentCatalog'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'catalogName' => [
                'required', 'string', 'max:255',
                Rule::unique('quote_catalog', 'catalogName')
                    ->where(fn ($q) => $q->where('userId', Auth::id())),
            ],
        ]);

        Auth::user()->quoteCatalogs()->create($validated);

        return back()->with('status', 'Каталог создан');
    }

    public function update(Request $request, QuoteCatalog $catalog)
    {
        $this->authorizeCatalog($catalog);

        $validated = $request->validate([
            'catalogName' => [
                'required', 'string', 'max:255',
                Rule::unique('quote_catalog', 'catalogName')
                    ->where(fn ($q) => $q->where('userId', Auth::id()))
                    ->ignore($catalog->catalogId, 'catalogId'),
            ],
        ]);

        $catalog->update($validated);

        return back()->with('status', 'Каталог переименован');
    }

    public function destroy(QuoteCatalog $catalog)
    {
        $this->authorizeCatalog($catalog);

        $catalog->delete();

        return back()->with('status', 'Каталог удалён');
    }

    public function attachQuote(QuoteCatalog $catalog, Quote $quote)
    {
        $this->authorizeCatalog($catalog);

        if ($quote->status !== 'approved') {
            abort(404);
        }

        $catalog->quotes()->syncWithoutDetaching([$quote->quoteId]);

        return back()->with('status', 'Добавлено в каталог');
    }

    public function detachQuote(QuoteCatalog $catalog, Quote $quote)
    {
        $this->authorizeCatalog($catalog);

        $catalog->quotes()->detach($quote->quoteId);

        return back()->with('status', 'Убрано из каталога');
    }

    private function authorizeCatalog(QuoteCatalog $catalog): void
    {
        if ($catalog->userId !== Auth::id()) {
            abort(403);
        }
    }
}
