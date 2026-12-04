@extends('layouts/partial')

@section('styles')
    <link rel="stylesheet" href="{{asset('css/authentication.css')}}">
@endsection

@section('content')
    <main>
        <a href="{{ route('home') }}" class="image-logo" title="На главную"></a>
        <div class="auth-window">
            <div class="head">
                <p>Вход</p>
                <a href="{{ route('register.show') }}">Регистрация</a>
            </div>
            <form action="{{ route('login.store') }}" method="POST" class="auth-form">
                @csrf

                <div class="field">
                    <input type="email" name="email" id="email" placeholder="*Email" required
                           value="{{ old('email') }}">
                    @error('email')
                    <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="field">
                    <input type="password" name="password" id="password" placeholder="*Пароль" required>

                    @if (session('login_error'))
                        <p class="form-error">{{ session('login_error') }}</p>
                    @elseif (isset($loginError))
                        <p class="form-error">{{ $loginError }}</p>
                    @endif
                </div>

                <button type="submit">Войти</button>
            </form>
            <div class="other">
                <p>Нет аккаунта?</p>
                <a href="{{ route('register.show') }}">Зарегистрироваться</a>
            </div>
        </div>
    </main>
@endsection
