<?php

namespace App\Http\Controllers;

use App\Models\Manga;
use App\Models\Quote;
use Illuminate\Http\Request;

class ApproveContentController extends Controller
{
    public function index()
    {
        $mangas = Manga::where('status', 'pending')
            ->with(['genres', 'alterNames', 'creator'])
            ->orderBy('mangaId')
            ->paginate(3, ['*'], 'mangaPage');

        $quotes = Quote::where('status', 'pending')
            ->with(['tags', 'manga', 'creator'])
            ->orderBy('quoteId')
            ->paginate(3, ['*'], 'quotePage');

        return view('approve-content', compact('mangas', 'quotes'));
    }

    public function approveManga(Manga $manga)
    {
        abort_if($manga->status !== 'pending', 404);

        $manga->update([
            'status'                => 'approved',
            'moderationCompletedAt' => now(),
        ]);

        return redirect()->route('approve.content')->with('status', 'Манга одобрена');
    }

    public function rejectManga(Request $request, Manga $manga)
    {
        abort_if($manga->status !== 'pending', 404);

        $validated = $request->validate([
            'rejectionReason' => 'required|string|max:500',
        ]);

        $manga->update([
            'status'                => 'rejected',
            'rejectionReason'       => $validated['rejectionReason'],
            'moderationCompletedAt' => now(),
        ]);

        return redirect()->route('approve.content')->with('status', 'Манга отклонена');
    }

    public function approveQuote(Quote $quote)
    {
        abort_if($quote->status !== 'pending', 404);

        $quote->update([
            'status'                => 'approved',
            'moderationCompletedAt' => now(),
        ]);

        return redirect()->route('approve.content')->with('status', 'Цитата одобрена');
    }

    public function rejectQuote(Request $request, Quote $quote)
    {
        abort_if($quote->status !== 'pending', 404);

        $validated = $request->validate([
            'rejectionReason' => 'required|string|max:500',
        ]);

        $quote->update([
            'status'                => 'rejected',
            'rejectionReason'       => $validated['rejectionReason'],
            'moderationCompletedAt' => now(),
        ]);

        return redirect()->route('approve.content')->with('status', 'Цитата отклонена');
    }
}
