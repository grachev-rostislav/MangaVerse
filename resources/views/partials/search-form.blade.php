@php
    $resultCount = $resultCount ?? 0;
@endphp


<form class="search-form" action="{{ $route }}" method="GET">
    <div class="search-field">
        <span class="search-icon"></span>
        <input type="text"
               name="search"
               value="{{ request('search') }}"
               placeholder="{{ $placeholder }}"
               autocomplete="off">

        @if (request('search') !== null && request('search') !== '')
            <a href="{{ $route }}" class="search-clear" title="Очистить поиск">×</a>
        @endif

        <button type="submit">Найти</button>
    </div>

    {{-- Показывается только при активном поиске и места не занимает --}}
    @if (request('search') !== null && request('search') !== '')
        <p class="search-result-info">
            Найдено: {{ $resultCount }} по запросу «{{ request('search') }}»
        </p>
    @endif
</form>
