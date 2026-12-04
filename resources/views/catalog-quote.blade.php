@extends('layouts/app')

@section('styles')
    <link rel="stylesheet" href="{{asset('css/catalog-quote.css')}}">
@endsection

@section('content')
    <main>
        <section class="quote-section">
            <div class="catalog-head">
                <h2>Каталог Цитат</h2>
                @include('partials.search-form', [
                    'route' => route('quote.catalog'),
                    'placeholder' => 'Текст цитаты или имя героя…',
                    'resultCount' => $quotes->count(),
                ])
            </div>

            <div class="quote-cards">
                @forelse ($quotes as $quote)
                    @include('partials.quote-card', ['quote' => $quote, 'catalogs' => $catalogs])
                @empty
                    <p class="empty-section-text">
                        @if (request('search') !== null && request('search') !== '')
                            Ничего не нашлось — попробуй другой текст
                        @else
                            Пока нет одобренных цитат
                        @endif
                    </p>
                @endforelse
            </div>
        </section>
    </main>
@endsection
