@extends('layouts/app')

@section('styles')
    <link rel="stylesheet" href="{{asset('css/account-quote.css')}}">
@endsection

@section('content')
    <main>
        <div>
            <div class="avatar-image">
                <img src="{{ auth()->user()->avatar
            ? asset('storage/' . auth()->user()->avatar)
            : asset('img/header/Avatar.svg') }}" alt="Аватар">
            </div>
            <h2>{{ auth()->user()->nickname ?? 'Новый пользователь' }}</h2>
            <a href="#" class="edit-profile-btn">Редактировать</a>
        </div>
        <div>
            <div class="list-catalogs">
                @forelse ($catalogs as $catalog)
                    <a href="{{ route('account.quote', ['catalog' => $catalog->catalogId]) }}"
                       class="{{ $currentCatalog && $currentCatalog->catalogId === $catalog->catalogId ? 'selected' : '' }}">
                        {{ $catalog->catalogName }}
                    </a>
                @empty
                    <p>Пока нет ни одного каталога</p>
                @endforelse
            </div>
            <a href="#">Редактировать</a>
            @include('partials.catalogs-window', ['type' => 'quote'])
        </div>
        <div class="account-switch-div">
            <p>Манга</p>
            <a href="/account-manga" class="account-switch">
                <div></div>
            </a>
            <p>Цитаты</p>
        </div>
        <div class="overlay {{ $errors->has('password') ? 'active' : '' }}"></div>
        @include('partials.edit-profile')

        <section class="quote-section">
            <div class="quote-cards">
                @forelse ($quotes as $quote)
                    @include('partials.quote-card', ['quote' => $quote, 'currentCatalog' => $currentCatalog])
                @empty
                    <p class="empty-list">
                        @if ($currentCatalog)
                            В этом каталоге пока нет цитат
                        @else
                            Создайте каталог, чтобы собирать цитаты
                        @endif
                    </p>
                @endforelse
            </div>
        </section>
    </main>
@endsection
