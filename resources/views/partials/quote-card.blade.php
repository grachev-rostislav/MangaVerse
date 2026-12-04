<article class="quote-card">
    <div class="text-part">
        <p>«{{ $quote->text }}»</p>
    </div>

    @php
        $visibleTags = $quote->tags->take(3);
        $hiddenTagsCount = $quote->tags->count() - $visibleTags->count();
    @endphp

    @if ($quote->tags->isNotEmpty())
        <div class="tags-div">
            @foreach ($visibleTags as $tag)
                <div class="tag-div">
                    <p>{{ $tag->tagName }}</p>
                </div>
            @endforeach

            @if ($hiddenTagsCount > 0)
                <div class="tag-div tag-div-more" title="{{ $quote->tags->pluck('tagName')->implode(', ') }}">
                    <p>+{{ $hiddenTagsCount }}</p>
                </div>
            @endif
        </div>
    @endif

    <div class="bottom-part">
        <p>{{ $quote->heroName ?: 'Не указан' }}</p>

        @if ($quote->manga)
            <a href="{{ route('manga.catalog', ['search' => $quote->manga->name]) }}">Источник</a>
        @else
            <span class="no-source">Без источника</span>
        @endif

        @if (!empty($currentCatalog))
            {{-- аккаунт: клик по иконке убирает из открытого каталога --}}
            <form action="{{ route('quote-catalog.quotes.detach', [$currentCatalog, $quote]) }}"
                  method="POST">
                @csrf
                @method('DELETE')
                <button type="submit" class="add-in-catalog-div"
                        title="Удалить из каталога «{{ $currentCatalog->catalogName }}»"></button>
            </form>
        @elseif (isset($catalogs))
            @php
                $quoteCatalogIds = $quote->catalogs->pluck('catalogId');
            @endphp
            <div class="add-in-catalog-div" title="Добавить в каталог">
                <div class="catalogs">
                    @forelse ($catalogs as $catalog)
                        @if ($quoteCatalogIds->contains($catalog->catalogId))
                            <div class="catalog disabled"
                                 title="Уже в этом каталоге">{{ $catalog->catalogName }}</div>
                        @else
                            <form action="{{ route('quote-catalog.quotes.attach', [$catalog, $quote]) }}"
                                  method="POST">
                                @csrf
                                <button type="submit" class="catalog">{{ $catalog->catalogName }}</button>
                            </form>
                        @endif
                    @empty
                        <div class="catalog">Нет каталогов</div>
                    @endforelse
                </div>
            </div>
        @elseif (auth()->check() && auth()->user()->role === 'admin')
            {{-- админ: удаление цитаты --}}
            <form action="{{ route('quote.destroy', $quote) }}" method="POST"
                  onsubmit="return confirm('Удалить цитату безвозвратно?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="delete-quote-div" title="Удалить цитату"></button>
            </form>
        @endif
    </div>
</article>
