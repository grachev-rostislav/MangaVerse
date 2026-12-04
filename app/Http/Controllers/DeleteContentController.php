<?php

namespace App\Http\Controllers;

use App\Models\Manga;
use App\Models\Quote;
use Illuminate\Support\Facades\Storage;

class DeleteContentController extends Controller
{
    public function destroyManga(Manga $manga)
    {
        if ($manga->image) {
            Storage::disk('public')->delete($manga->image);
        }

        $manga->delete();

        return redirect()->back();
    }

    public function destroyQuote(Quote $quote)
    {
        if (!empty($quote->image)) {
            Storage::disk('public')->delete($quote->image);
        }

        $quote->delete();

        return redirect()->back();
    }
}
