<?php

namespace App\Support;

use App\Models\Manga;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Http;

class MangaLibLink
{
    private const API_URL = 'https://api.lib.social/api/manga';
    private const BASE_URL = 'https://mangalib.me/ru/manga/';

    public static function findUrl(Manga $manga): ?string
    {
        $names = Arr::prepend(
            $manga->alterNames->pluck('alterName')->all(),
            $manga->name
        );

        foreach ($names as $name) {
            $slug = self::searchSlug($name);

            if ($slug !== null) {
                return self::BASE_URL . $slug;
            }
        }

        return null;
    }

    private static function searchSlug(string $name): ?string
    {
        try {
            $response = Http::timeout(5)->get(self::API_URL, [
                'site_id[]' => 1,
                'q'         => $name,
            ]);
        } catch (\Throwable) {
            return null;
        }

        if (!$response->successful()) {
            return null;
        }

        $data = $response->json('data');

        if (empty($data) || !is_array($data)) {
            return null;
        }

        return $data[0]['slug_url'] ?? null;
    }
}
