@extends('layouts/app')

@section('styles')
    <link rel="stylesheet" href="{{asset('css/offer-content.css')}}">
@endsection

@section('content')
    <main>
        <div class="manga-section">
            <h2>Предложить мангу</h2>
            <form action="{{ route('offer.manga.store') }}" method="POST"
                  enctype="multipart/form-data" class="manga-form">
                @csrf

                <div class="title">
                    <h3>Название</h3>
                    <input type="text" name="name" value="{{ old('name') }}">
                    @error('name')<p class="form-error">{{ $message }}</p>@enderror
                    <p class="hint">Русское или английское название произведения, если вы хотите чтобы у карточки была ссылка на MangaLib, лучше взять название оттуда.</p>
                </div>

                <div class="alt-name">
                    <h3>Альтернативные названия</h3>

                    <div class="variants">
                        @foreach (old('alterNames', []) as $alt)
                            <div class="variant">
                                <input type="text" name="alterNames[]" value="{{ $alt }}">
                                <img src="{{ asset('img/main/DeleteVariant.svg') }}" alt="Удалить вариант">
                            </div>
                        @endforeach
                        <button type="button" class="add-alt-name">Добавить</button>
                    </div>
                    @error('alterNames')<p class="form-error">{{ $message }}</p>@enderror
                    <p class="hint">Все прочие названия произведения, оптимальное количество: 1 - 3.</p>
                </div>

                <div class="description">
                    <h3>Описание</h3>
                    <textarea name="description" rows="15">{{ old('description') }}</textarea>
                    @error('description')<p class="form-error">{{ $message }}</p>@enderror
                </div>

                <div class="genre">
                    <h3>Жанры</h3>
                    <div class="variants">
                        @foreach (old('genreNames', []) as $oldGenre)
                            <div class="variant">
                                <p>{{ $oldGenre }}</p>
                                <input type="hidden" name="genreNames[]" value="{{ $oldGenre }}">
                                <img src="{{ asset('img/main/DeleteVariant.svg') }}" alt="Удалить вариант">
                            </div>
                        @endforeach
                        <div class="genre-add-div">
                            <select class="genre-select">
                                <option value="">Выбрать жанр</option>
                                @foreach ($genres as $genre)
                                    <option value="{{ $genre->genreName }}">{{ $genre->genreName }}</option>
                                @endforeach
                            </select>
                            <button type="button" class="add-genre">Добавить</button>
                        </div>
                    </div>
                </div>

                <div class="author">
                    <h3>Автор</h3>
                    <input type="text" name="author" value="{{ old('author') }}">
                    @error('author')<p class="form-error">{{ $message }}</p>@enderror
                </div>

                <div class="image">
                    <h3>Изображение</h3>
                    <div class="image-div">
                        <p>Файл не выбран</p>
                        <label for="fileInput" style="cursor: pointer;">
                            <input type="file" id="fileInput" name="image" accept="image/*" style="display: none;">
                            <div class="select">Выбрать</div>
                        </label>
                    </div>
                    @error('image')<p class="form-error">{{ $message }}</p>@enderror
                    <p class="hint">Доступные форматы: JPG, PNG, WEBP. Желательно вертикальное
                        изображение с соотношением сторон около 3:5 — на карточке оно обрезается под этот формат.</p>
                </div>


                <div class="bottom-part">
                    <hr>
                    <div>
                        <button type="submit">Сохранить</button>
                        <p>Вся форма отправится в модерацию</p>
                    </div>
                </div>
            </form>
        </div>

        <div class="quote-section">
            <h2>Предложить цитату</h2>
            <form action="{{ route('offer.quote.store') }}" method="POST" class="quote-form">
                @csrf

                <div class="quote-text">
                    <h3>Текст цитаты</h3>
                    <textarea name="text" rows="15">{{ old('text') }}</textarea>
                    @error('text')<p class="form-error">{{ $message }}</p>@enderror
                </div>

                <div class="tag">
                    <h3>Теги</h3>
                    <div class="variants">
                        @foreach (old('tagNames', []) as $oldTag)
                            <div class="variant">
                                <p>{{ $oldTag }}</p>
                                <input type="hidden" name="tagNames[]" value="{{ $oldTag }}">
                                <img src="{{ asset('img/main/DeleteVariant.svg') }}" alt="Удалить вариант">
                            </div>
                        @endforeach
                        <div class="tag-add-div">
                            <select class="tag-select">
                                <option value="">Выбрать тег</option>
                                @foreach ($tags as $tag)
                                    <option value="{{ $tag->tagName }}">{{ $tag->tagName }}</option>
                                @endforeach
                            </select>
                            <button type="button" class="add-tag">Добавить</button>
                        </div>
                    </div>
                </div>

                <div class="manga-source">
                    <h3>Манга-источник</h3>
                    <select name="mangaId">
                        <option value="">Без источника</option>
                        @foreach ($mangas as $manga)
                            <option value="{{ $manga->mangaId }}" @selected(old('mangaId') == $manga->mangaId)>
                                {{ $manga->name }}
                            </option>
                        @endforeach
                    </select>
                    <p class="hint">Необязательно. Одобренное произведение - источник вашей цитаты.</p>
                </div>

                <div class="hero-source">
                    <h3>Герой-источник</h3>
                    <input type="text" name="heroName" value="{{ old('heroName') }}">
                    @error('heroName')<p class="form-error">{{ $message }}</p>@enderror
                    <p class="hint">Необязательно. Имя или псевдоним героя, создавшего цитату.</p>
                </div>

                <div class="bottom-part">
                    <hr>
                    <div>
                        <button type="submit">Сохранить</button>
                        <p>Вся форма отправится в модерацию</p>
                    </div>
                </div>
            </form>
        </div>
    </main>
@endsection
