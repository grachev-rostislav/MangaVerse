<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'MangaVerse')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @yield('styles')
    <script src="{{ asset('scripts/main.js') }}" defer></script>
</head>
<style>
    .status-message {
        font-family: 'OpenSans';
        font-size: 16px;
        font-weight: 600;
        color: rgba(253, 119, 106, 1);
        text-align: center;
        display: block;
        margin: 0 auto;
    }
</style>
@php
    $user = auth()->user();
    $isModerator = $user && $user->role === 'moderator';
    $isAdmin = $user && $user->role === 'admin';
@endphp

<body>
    <header>
        <div class="base-header">
            <a href="{{ route('home') }}" class="image-logo-header"
                @class(['active' => request()->routeIs('home')])></a>

            <nav class="first-nav">
                <a href="{{ route('manga.catalog') }}"
                   @class(['active' => request()->routeIs('manga.catalog')])
                   @if (request()->routeIs('manga.catalog')) aria-current="page" @endif>
                    <img src="{{ asset('img/header/IconManga.svg') }}" alt="Иконка манги"> Манга
                </a>
                <a href="{{ route('quote.catalog') }}"
                   @class(['active' => request()->routeIs('quote.catalog')])
                   @if (request()->routeIs('quote.catalog')) aria-current="page" @endif>
                    <img src="{{ asset('img/header/IconQuote.svg') }}" alt="Иконка цитаты"> Цитаты
                </a>
            </nav>


            <nav class="second-nav">
                @guest
                    <a href="{{ route('login.show') }}"
                        @class(['active' => request()->routeIs('login.*', 'register.*')])>
                        <img src="{{ asset('img/header/IconInputAndReg.svg') }}" alt="Иконка вход/регистрация">
                        Вход/регистрация
                    </a>
                @endguest

                @auth
                    <a href="{{ route('offer.content') }}"
                       @class(['active' => request()->routeIs('offer.*')])
                       @if (request()->routeIs('offer.*')) aria-current="page" @endif>
                        <img src="{{ asset('img/header/IconOfferContent.svg') }}" alt="Иконка предложить мангу">
                        Предложить контент
                    </a>

                    @if ($isModerator or $isAdmin)
                        <a href="{{ route('approve.content') }}"
                           @class(['active' => request()->routeIs('approve.*')])
                           @if (request()->routeIs('approve.*')) aria-current="page" @endif>
                            <img src="{{ asset('img/header/IconApproveContent.svg') }}" alt="Иконка одобрить">
                            Одобрить контент
                        </a>
                    @endif

                    @if ($isAdmin)
                        <div class="admin-panel">
                            <a href="{{ route('taxonomies.index') }}"
                               @class(['admin-panel-link', 'active' => request()->routeIs('taxonomies.*')])
                               @if (request()->routeIs('taxonomies.*')) aria-current="page" @endif>
                                <img src="{{ asset('img/header/IconTaxonomies.svg') }}" alt="Иконка тегов и жанров">
                                Теги и жанры (А)
                            </a>

                            <a href="{{ route('users.index') }}"
                               @class(['admin-panel-link', 'active' => request()->routeIs('users*')])
                               @if (request()->routeIs('users*')) aria-current="page" @endif>
                                <img src="{{ asset('img/header/IconUsers.svg') }}" alt="Иконка пользователей">
                                Пользователи (А)
                            </a>
                        </div>
                    @endif
                @endauth
            </nav>

            <div class="menu">
                @auth
                    @if(!$isAdmin)
                        <a class="avatar-a-image" href="{{ route('account.manga') }}">
                            <img src="{{ $user->avatar
                                ? asset('storage/' . $user->avatar)
                                : asset('img/header/Avatar.svg') }}"
                                 alt="Аватар">
                        </a>
                    @else
                        Вы - админ
                    @endif
                    <div class="pod-menu-div">
                        <div class="pod-menu-div-image"></div>
                        <div class="pod-menu-div-content">
                            @unless ($isAdmin)
                                <a href="{{ route('account.manga') }}"
                                   class="pod-menu-div-select"
                                    @class(['active' => request()->routeIs('account.*')])>Личный кабинет</a>
                            @endunless
                            <a href="{{ route('manga.catalog') }}"
                               class="pod-menu-div-select"
                                @class(['active' => request()->routeIs('manga.catalog')])>Каталог манги</a>

                            <a href="{{ route('quote.catalog') }}"
                               class="pod-menu-div-select"
                                @class(['active' => request()->routeIs('quote.catalog')])>Каталог цитат</a>

                            <a href="{{ route('offer.content') }}"
                               class="pod-menu-div-select"
                                @class(['active' => request()->routeIs('offer.*')])>Предложить контент</a>

                            @if ($isModerator or $isAdmin)
                                <a href="{{ route('approve.content') }}"
                                   class="pod-menu-div-select"
                                    @class(['active' => request()->routeIs('approve.*')])>Одобрить контент</a>
                            @endif

                            @if ($isAdmin)
                                <a href="{{ route('taxonomies.index') }}"
                                   class="pod-menu-div-select"
                                    @class(['active' => request()->routeIs('taxonomies.*')])>Теги и жанры (А)</a>
                            @endif

                            @if ($isAdmin)
                                <a href="{{ route('users.index') }}"
                                   class="pod-menu-div-select"
                                    @class(['active' => request()->routeIs('users*')])>Пользователи (А)</a>
                            @endif

                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="pod-menu-div-select">Выход</button>
                            </form>
                        </div>
                    </div>
                @endauth
            </div>
        </div>
    </header>


    @if (session('status'))
        <p class="status-message">{{ session('status') }}</p>
    @endif

    @yield('content')

    <footer>
        <section class="up-section">
            <div>
                <div class="info-div">
                    <h3>О проекте</h3>
                    <p>MangaVerse — каталог манги и цитат, созданный фанатами для фанатов</p>
                </div>
                <div class="reference-div">
                    <h3>Связаться с нами</h3>
                    <div class="email-div">
                        <p>Email:</p>
                        <a href="mailto:mangaverse@mail.ru">mangaverse@mail.ru</a>
                    </div>
                </div>
            </div>
        </section>
        <section class="bottom-section">
            <div>
                <a href="{{ route('home') }}" class="image-logo-footer"></a>
                <p>© 2025 MangaVerse. Все права защищены.</p>
            </div>
        </section>
    </footer>
</body>
</html>
