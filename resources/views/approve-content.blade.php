@extends('layouts/app')

@section('styles')
    <link rel="stylesheet" href="{{asset('css/approve-content.css')}}">
@endsection

@section('content')
    <main>
        <div class="heading">
            <h2>Отправленная на проверку манга</h2>
            <h3>Осталось карт: {{ $mangas->total() }}</h3>
        </div>
        <section class="manga-section">
            <div>
                <div class="left-arrow-div-image">
                    @if (!$mangas->onFirstPage())
                        <a href="{{ route('approve.content', array_filter(request()->query(), fn ($k) => $k !== 'mangaPage', ARRAY_FILTER_USE_KEY) + ['mangaPage' => $mangas->currentPage() - 1]) }}"></a>
                    @endif
                </div>
                <div class="manga-cards">
                    @forelse ($mangas as $manga)
                        @include('partials.manga-card', ['manga' => $manga])
                    @empty
                        <p class="empty-list">Новой манги на модерации нет</p>
                    @endforelse
                </div>
                <div class="right-arrow-div-image">
                    @if ($mangas->hasMorePages())
                        <a href="{{ route('approve.content', array_filter(request()->query(), fn ($k) => $k !== 'mangaPage', ARRAY_FILTER_USE_KEY) + ['mangaPage' => $mangas->currentPage() + 1]) }}"></a>
                    @endif
                </div>
            </div>

            @if ($mangas->count())
                <div class="approve-dates-row">
                    @foreach ($mangas as $manga)
                        <p class="approve-date">{{ $manga->created_at->translatedFormat('d.m.Y') }}</p>
                    @endforeach
                </div>
            @endif

            <div>
                @foreach ($mangas as $manga)
                    <div class="approve-div">
                        <form action="{{ route('approve.manga.approve', $manga) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="accept">
                                <img src="img/main/accept.svg" alt="принять">
                            </button>
                        </form>
                        <button type="button" class="reject"
                                data-action="{{ route('approve.manga.reject', $manga) }}">
                            <img src="img/main/reject.svg" alt="отклонить">
                        </button>
                    </div>
                @endforeach
            </div>
        </section>

        <div class="heading">
            <h2>Отправленные на проверку цитаты</h2>
            <h3>Осталось карт: {{ $quotes->total() }}</h3>
        </div>
        <section class="quote-section">
            <div>
                <div class="left-arrow-div-image">
                    @if (!$quotes->onFirstPage())
                        <a href="{{ route('approve.content', array_filter(request()->query(), fn ($k) => $k !== 'quotePage', ARRAY_FILTER_USE_KEY) + ['quotePage' => $quotes->currentPage() - 1]) }}"></a>
                    @endif
                </div>
                <div class="quote-cards">
                    @forelse ($quotes as $quote)
                        @include('partials.quote-card', ['quote' => $quote])
                    @empty
                        <p class="empty-list">Новых цитат на модерации нет</p>
                    @endforelse
                </div>
                <div class="right-arrow-div-image">
                    @if ($quotes->hasMorePages())
                        <a href="{{ route('approve.content', array_filter(request()->query(), fn ($k) => $k !== 'quotePage', ARRAY_FILTER_USE_KEY) + ['quotePage' => $quotes->currentPage() + 1]) }}"></a>
                    @endif
                </div>
            </div>

            @if ($quotes->count())
                <div class="approve-dates-row">
                    @foreach ($quotes as $quote)
                        <p class="approve-date">{{ $quote->created_at->translatedFormat('d.m.Y') }}</p>
                    @endforeach
                </div>
            @endif

            <div>
                @foreach ($quotes as $quote)
                    <div class="approve-div">
                        <form action="{{ route('approve.quote.approve', $quote) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="accept">
                                <img src="img/main/accept.svg" alt="принять">
                            </button>
                        </form>
                        <button type="button" class="reject"
                                data-action="{{ route('approve.quote.reject', $quote) }}">
                            <img src="img/main/reject.svg" alt="отклонить">
                        </button>
                    </div>
                @endforeach
            </div>
        </section>

        <div class="reject-modal" id="rejectModal" hidden>
            <div class="reject-modal-content">
                <h3>Причина отклонения</h3>
                <textarea id="rejectionReason" rows="4" maxlength="500"></textarea>
                <p class="form-error" id="rejectError" hidden>Причина обязательна</p>
                <div>
                    <button type="button" id="rejectCancel">Отмена</button>
                    <button type="button" id="rejectConfirm">Отклонить</button>
                </div>
            </div>
        </div>

        <form id="rejectForm" method="POST" action="">
            @csrf
            @method('PATCH')
            <input type="hidden" name="rejectionReason" id="rejectReasonInput">
        </form>
    </main>
@endsection
