@extends('layouts/partial')

@section('styles')
    <link rel="stylesheet" href="{{asset('css/register.css')}}">
@endsection

@section('content')
    <main>
        <a href="{{ route('home') }}" class="image-logo" title="На главную"></a>
        <div class="register-window">
            <div class="head">
                <a href="{{ route('login.show') }}">Вход</a>
                <p>Регистрация</p>
            </div>
            <form action="{{ route('register.store') }}" method="POST" class="register-form">
                @csrf

                <div class="field">
                    <input type="email" name="email" id="email" placeholder="*Email" required
                           value="{{ old('email') }}">
                    @error('email')
                    <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="field">
                    <input type="password" name="password" id="password" placeholder="*Пароль" required
                    minlength="6", maxlength="20", pattern="^(?=.*[А-Яа-яЁёA-Za-z])(?=.*\d)[^\s]+$", autocomplete="new-password">
                    <p class="password-hint">от 6 до 20 символов, минимум одна буква и одна цифра</p>

                    @error('password')
                    <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="field">
                    <input type="password" name="password_confirmation" id="password_confirmation"
                           placeholder="*Повтор пароля" required>
                    @error('password')
                    @if (old('password_confirmation'))
                        <p class="form-error">Пароли не совпадают</p>
                    @endif
                    @enderror
                </div>

                <button type="submit">Зарегистрироваться</button>
            </form>
            <div class="other">
                <p>Уже есть аккаунт?</p>
                <a href="{{ route('login.show') }}">Войти</a>
            </div>
        </div>
    </main>
@endsection
