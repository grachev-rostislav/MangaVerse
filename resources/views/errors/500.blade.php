@extends('layouts.partial')

@section('styles')
    <link rel="stylesheet" href="{{asset('css/error.css')}}">
@endsection

@section('content')
    <main>
        <div class="up-div">
            <p>500</p>
            <p>Ошибка сервера</p>
        </div>
        <p>Технические шоколадки</p>
        <div class="down-div">
            <p>Перейдите, пожалуйста на</p>
            <a href="{{route('home')}}">главную страницу</a>
        </div>
    </main>
@endsection
