@php
    // prefix маршрутов берём из типа каталога; если type не передан — по умолчанию «манга»
    $prefix = ($type ?? 'manga') === 'quote' ? 'quote-catalog' : 'manga-catalog';
@endphp

<div class="window-add-new-catalog">
    <p>Редактирование каталогов</p>

    {{-- Прокручиваемый список каталогов --}}
    <div class="catalogs-list">
        @forelse ($catalogs as $catalog)
            <div class="new-catalog">
                <div class="actions">
                    {{-- форма переименования: инпут сам является названием каталога --}}
                    <form action="{{ route($prefix.'.update', $catalog->catalogId) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <input type="text" name="catalogName"
                               value="{{ old('catalogName', $catalog->catalogName) }}">
                        <button type="submit">
                            <img src="{{ asset('img/main/RenameCatalog.svg') }}" alt="Переименовать">
                        </button>
                    </form>

                    {{-- удаление --}}
                    <form action="{{ route($prefix.'.destroy', $catalog->catalogId) }}"
                          method="POST"
                          onsubmit="return confirm('Удалить каталог вместе с содержимым?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit">
                            <img src="{{ asset('img/main/DeleteFromCatalogWhite.svg') }}" alt="Удалить">
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <p class="empty-list">Создай первый каталог ↓</p>
        @endforelse
    </div>


    {{-- Блок добавления: стильное поле ввода + круглая кнопка с плюсиком --}}
    <div class="append-block">
        <form action="{{ route($prefix.'.store') }}" method="POST" class="append-form">
            @csrf
            <input type="text" name="catalogName" placeholder="Название нового каталога" autocomplete="off">
            <button type="submit" class="append-btn" aria-label="Добавить новый каталог">
                <img src="{{ asset('img/main/AppendNewCatalog.svg') }}" alt="">
            </button>
        </form>
    </div>

    @error('catalogName')
    <p class="error">{{ $message }}</p>
    @enderror
</div>
