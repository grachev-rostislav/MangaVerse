@extends('layouts/app')

@section('styles')
    <link rel="stylesheet" href="{{asset('css/catalog-manga.css')}}">
@endsection

@section('content')
    <main>
        <section class="manga-section">
            <div class="catalog-head">
                <h2>Каталог манги</h2>

                @include('partials.search-form', [
                    'route' => route('manga.catalog'),
                    'placeholder' => 'Название…',
                    'resultCount' => $mangas->count(),
                ])
            </div>
            <div class="manga-cards">
                @forelse ($mangas as $manga)
                    @include('partials.manga-card', ['manga' => $manga, 'catalogs' => $catalogs])
                @empty
                    <p class="empty-section-text">
                        @if (request('search') !== null && request('search') !== '')
                            Ничего не нашлось — попробуй другое название
                        @else
                            Пока нет одобренных манг
                        @endif
                    </p>
                @endforelse

            </div>
        </section>
    </main>
@endsection
