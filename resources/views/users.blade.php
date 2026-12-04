@extends('layouts/app')

@section('styles')
    <link rel="stylesheet" href="{{asset('css/users.css')}}">
@endsection

@section('content')
    <main>
        <section class="users-section">
            <h2>Пользователи</h2>

            @php
                $roles = [
                    'admin' => 'Админ',
                    'moderator' => 'Модератор',
                    'user' => 'Пользователь',
                ];
            @endphp

            <div class="users-list">
                @forelse ($users as $user)

                    <div class="user-row">
                        <div class="user-avatar">
                            <img src="{{ $user->avatar
            ? asset('storage/' . $user->avatar)
            : asset('img/header/Avatar.svg') }}" alt="Аватар">
                        </div>
                        <p class="user-name">{{ $user->email }}</p>

                        <div class="user-actions">
                            <span class="user-role role-{{ $user->role }}">
                                {{ $roles[$user->role] ?? 'Пользователь' }}
                            </span>
                        </div>

                        @if ($user->role !== 'admin')
                            <form action="{{ route('users.role', $user) }}" method="POST" class="role-button-form"
                                  onsubmit="return confirm('Вы точно уверены?');">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="role-button">
                                    {{ $user->role === 'user' ? 'Назначить модератором' : 'Лишить прав' }}
                                </button>
                            </form>
                        @endif
                    </div>

                @empty
                    <p class="empty-list">Пока нет ни одного пользователя</p>
                @endforelse
            </div>
        </section>
    </main>
@endsection
