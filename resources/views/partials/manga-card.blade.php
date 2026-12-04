<article class="manga-card">
    <div class="card-side card-front">
        <div class="image-part"
             @if (!empty($manga->image))
                 style="background-image: url('{{ asset('storage/' . $manga->image) }}')"
            @endif></div>
        <div class="content-part">
            <h3>{{ $manga->name }}</h3>

            @if ($manga->alterNames->isNotEmpty())
                <div class="alt-names-select" tabindex="0">
                    <div class="select-header">
                        <span class="selected-text">Альтерн. названия</span>
                        <span class="arrow">▼</span>
                    </div>
                    <div class="select-options">
                        @foreach ($manga->alterNames as $altName)
                            <div class="option-select">{{ $altName->alterName }}</div>
                        @endforeach
                    </div>
                </div>
            @endif

            <div class="bottom-content-div">
                @if ($manga->genres->isNotEmpty())
                    @php
                        $visibleGenres = $manga->genres->take(2);
                        $hiddenGenresCount = $manga->genres->count() - $visibleGenres->count();
                    @endphp
                    <div class="genres-div">
                        @foreach ($visibleGenres as $genre)
                            <div class="genre-div"><p>{{ $genre->genreName }}</p></div>
                        @endforeach
                        @if ($hiddenGenresCount > 0)
                            <div class="genre-div genre-div-more"
                                 title="{{ $manga->genres->pluck('genreName')->implode(', ') }}">
                                <p>+{{ $hiddenGenresCount }}</p>
                            </div>
                        @endif
                    </div>
                @else
                    <div class="genres-div"><div class="genre-div"><p>Без жанра</p></div></div>
                @endif

                @if (!empty($currentCatalog))
                    {{-- аккаунт: клик по иконке убирает из открытого каталога --}}
                    <form action="{{ route('manga-catalog.mangas.detach', [$currentCatalog, $manga]) }}"
                          method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="add-in-catalog-div"
                                title="Удалить из каталога «{{ $currentCatalog->catalogName }}»"></button>
                    </form>
                @elseif (isset($catalogs))
                    @php
                        $mangaCatalogIds = $manga->catalogs->pluck('catalogId');
                    @endphp
                    <div class="add-in-catalog-div" title="Добавить в каталог">
                        <div class="catalogs">
                            @forelse ($catalogs as $catalog)
                                @if ($mangaCatalogIds->contains($catalog->catalogId))
                                    <div class="catalog disabled"
                                         title="Уже в этом каталоге">{{ $catalog->catalogName }}</div>
                                @else
                                    <form action="{{ route('manga-catalog.mangas.attach', [$catalog, $manga]) }}"
                                          method="POST">
                                        @csrf
                                        <button type="submit" class="catalog">{{ $catalog->catalogName }}</button>
                                    </form>
                                @endif
                            @empty
                                <div class="catalog">Нет каталогов — создайте на своей странице</div>
                            @endforelse
                        </div>
                    </div>
                @elseif (auth()->check() && auth()->user()->role === 'admin')
                    {{-- админ: удаление манги --}}
                    <form action="{{ route('manga.destroy', $manga) }}" method="POST"
                          onsubmit="return confirm('Удалить мангу «{{ $manga->name }}» безвозвратно?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="delete-manga-div" title="Удалить мангу"></button>
                    </form>
                @endif
            </div>
        </div>
    </div>
    <div class="card-side card-back">
        <p class="description">{{ $manga->description }}</p>
        <div class="card-footer">
            @if (!empty($manga->author))
                <p class="details">{{ $manga->author }}</p>
            @endif
            @if (!empty($manga->libUrl))
                <a href="{{ $manga->libUrl }}" target="_blank" rel="noopener" class="lib-link">
                    MangaLib>
                </a>
            @endif
        </div>
    </div>
</article>
