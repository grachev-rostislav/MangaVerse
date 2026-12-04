@extends('layouts.partial')

@section('styles')
    <link rel="stylesheet" href="{{asset('css/error.css')}}">
@endsection

@section('content')
    <main>
        <div class="up-div">
            <p>403</p>
            <p>Нет доступа</p>
        </div>
        <p>Тебе сюда нельзя</p>
        <div class="down-div">
            <p>Перейдите, пожалуйста на</p>
            <a href="{{route('home')}}">главную страницу</a>
        </div>
    </main>
@endsection
