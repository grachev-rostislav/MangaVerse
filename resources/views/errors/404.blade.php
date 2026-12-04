@extends('layouts.partial')

@section('styles')
    <link rel="stylesheet" href="{{asset('css/error.css')}}">
@endsection

@section('content')
    <main>
        <div class="up-div">
            <p>404</p>
            <p>Страница не найдена</p>
        </div>
        <p>Скорее всего вы тут из-за очепятки в адресе страницы</p>
        <div class="down-div">
            <p>Перейдите, пожалуйста на</p>
            <a href="{{route('home')}}">главную страницу</a>
        </div>
    </main>
@endsection
