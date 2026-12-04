@extends('layouts/app')

@section('styles')
    <link rel="stylesheet" href="{{asset('css/home.css')}}">
@endsection

@section('content')
    @php
        $showMangaArrows = $mangas->count() > 8;
        $showQuoteArrows = $quotes->count() > 8;
    @endphp

    <main>
        <section class="manga-section">
            <h2>Новинки манги</h2>
            <div>
                @if ($showMangaArrows)
                    <div class="left-arrow-div-image"></div>
                @endif
                <div class="manga-cards">
                    @forelse ($mangas as $manga)
                        @include('partials.manga-card', ['manga' => $manga, 'catalogs' => $mangaCatalogs])
                    @empty
                        <p class="empty-section-text">Пока нет произведений</p>
                    @endforelse
                </div>
                @if ($showMangaArrows)
                    <div class="right-arrow-div-image"></div>
                @endif
            </div>
        </section>

        <section class="quote-section">
            <h2>Новинки цитат</h2>
            <div>
                @if ($showQuoteArrows)
                    <div class="left-arrow-div-image"></div>
                @endif
                <div class="quote-cards">
                    @forelse ($quotes as $quote)
                        @include('partials.quote-card', ['quote' => $quote, 'catalogs' => $quoteCatalogs])
                    @empty
                        <p class="empty-section-text">Пока нет цитат</p>
                    @endforelse
                </div>
                @if ($showQuoteArrows)
                    <div class="right-arrow-div-image"></div>
                @endif
            </div>
        </section>
    </main>
@endsection
