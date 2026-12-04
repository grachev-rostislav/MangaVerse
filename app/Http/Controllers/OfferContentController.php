<?php

namespace App\Http\Controllers;

use App\Models\AlterName;
use App\Models\Genre;
use App\Models\Manga;
use App\Models\Quote;
use App\Models\Tag;
use App\Support\MangaLibLink;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OfferContentController extends Controller
{
    public function index()
    {
        return view('offer-content', [
            'genres' => Genre::orderBy('genreName')->get(),
            'tags'   => Tag::orderBy('tagName')->get(),
            'mangas' => Manga::where('status', 'approved')->orderBy('name')->get(),
        ]);
    }


    public function createManga()
    {
        return view('offer-manga', [
            'genres' => Genre::orderBy('genreName')->get(),
        ]);
    }

    public function storeManga(Request $request)
    {
        $this->cleanArrayInput($request, 'alterNames');

        $validated = $request->validate([
            'name'         => 'required|string|max:255',
            'description'  => 'required|string',
            'author'       => 'nullable|string|max:255',
            'image'        => 'required|image|max:5120',
            'genreNames'   => 'nullable|array',
            'genreNames.*' => 'string|exists:genre,genreName',
            'alterNames'   => 'nullable|array',
            'alterNames.*' => 'string|max:255',
        ]);

        $manga = DB::transaction(function () use ($validated, $request) {
            $manga = Manga::create([
                'name'        => $validated['name'],
                'description' => $validated['description'],
                'author'      => $validated['author'] ?? null,
                'image'       => $request->file('image')->store('mangaImages', 'public'),
                'status'      => 'pending',
                'createdBy'   => Auth::id(),
            ]);

            if (!empty($validated['genreNames'])) {
                $manga->genres()->attach($validated['genreNames']);
            }

            foreach ($validated['alterNames'] ?? [] as $altName) {
                $alter = AlterName::firstOrCreate(['alterName' => trim($altName)]);
                $manga->alterNames()->syncWithoutDetaching([$alter->alterNameId]);
            }

            return $manga;
        });

        $this->attachLibUrl($manga);

        return redirect()->route('offer.content')
            ->with('status', 'Произведение отправлено на модерацию');
    }

    public function createQuote()
    {
        return view('offer-quote', [
            'mangas' => Manga::where('status', 'approved')->orderBy('name')->get(),
        ]);
    }

    public function storeQuote(Request $request)
    {
        $this->cleanArrayInput($request, 'tagNames');

        $validated = $request->validate([
            'mangaId'    => 'nullable|integer|exists:manga,mangaId',
            'heroName'   => 'nullable|string|max:255',
            'text'       => 'required|string|max:1000',
            'tagNames'   => 'nullable|array',
            'tagNames.*' => 'string|exists:tag,tagName',
        ]);

        $quote = Quote::create([
            'mangaId'   => $validated['mangaId'] ?? null,
            'heroName'  => $validated['heroName'] ?? null,
            'text'      => $validated['text'],
            'status'    => 'pending',
            'createdBy' => Auth::id(),
        ]);

        if (!empty($validated['tagNames'])) {
            $quote->tags()->syncWithoutDetaching($validated['tagNames']);
        }

        return redirect()->route('offer.content')
            ->with('status', 'Цитата отправлена на модерацию');
    }

    private function cleanArrayInput(Request $request, string $field): void
    {
        $cleaned = array_values(array_filter(
            $request->input($field, []),
            fn ($value) => trim((string) $value) !== ''
        ));

        $request->merge([$field => $cleaned]);
    }

    private function attachLibUrl(Manga $manga): void
    {
        try {
            $manga->update(['libUrl' => MangaLibLink::findUrl($manga)]);
        } catch (Throwable $e) {
        }
    }
}
