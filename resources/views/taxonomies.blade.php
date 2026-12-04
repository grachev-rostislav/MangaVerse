@extends('layouts.app')

@section('title', 'Теги и жанры — MangaVerse')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/taxonomies.css') }}">
@endsection

@section('content')
    <main>
        <section class="taxonomies-section">
            <div class="taxonomies-head">
                <h2>Теги и жанры</h2>
            </div>

            <div class="panels">

                <section class="panel">
                    <h3>Теги</h3>

                    <form action="{{ route('tags.store') }}" method="POST" class="add-form">
                        @csrf
                        <input type="text" name="name" placeholder="Новый тег" maxlength="50" required>
                        <button type="submit">Добавить</button>
                    </form>
                    @error('name')
                    <p class="form-error">{{ $message }}</p>
                    @enderror

                    <ul class="chips">
                        @forelse ($tags as $tag)
                            <li class="chip">
                                <p>{{ $tag->tagName }}</p>
                                <form action="{{ route('tags.destroy', $tag) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" title="Удалить" aria-label="Удалить тег {{ $tag->tagName }}">×</button>
                                </form>
                            </li>
                        @empty
                            <li class="empty-chips">Тегов пока нет</li>
                        @endforelse
                    </ul>
                </section>

                <section class="panel">
                    <h3>Жанры</h3>

                    <form action="{{ route('genres.store') }}" method="POST" class="add-form">
                        @csrf
                        <input type="text" name="name" placeholder="Новый жанр" maxlength="50" required>
                        <button type="submit">Добавить</button>
                    </form>
                    @error('name')
                    <p class="form-error">{{ $message }}</p>
                    @enderror

                    <ul class="chips">
                        @forelse ($genres as $genre)
                            <li class="chip">
                                <p>{{ $genre->genreName }}</p>
                                <form action="{{ route('genres.destroy', $genre) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" title="Удалить" aria-label="Удалить жанр {{ $genre->genreName }}">×</button>
                                </form>
                            </li>
                        @empty
                            <li class="empty-chips">Жанров пока нет</li>
                        @endforelse
                    </ul>
                </section>

            </div>
        </section>
    </main>
@endsection
