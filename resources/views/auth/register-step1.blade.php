@extends('layouts.app')

@section('title', 'Регистрация — Чудо Обувь')
@section('header-title', 'Регистрация нового пользователя')

@section('content')
    <div style="max-width: 450px; margin: 30px auto;" class="secondary-block">

        @if($errors->any())
            <div style="background-color: #ff8080; padding: 10px; border-radius: 5px; margin-bottom: 15px;">
                <ul style="margin-left: 20px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <p style="text-align: center;">Вход через:</p>
        <form method="POST" action="{{ url('/register') }}">
            @csrf
            <div style="margin-bottom: 12px;">
                <label>Логин *:</label><br>
                <input type="text" name="login" value="{{ old('login') }}" required style="width: 100%; padding: 8px;">
            </div>
            <div style="margin-bottom: 12px;">
                <label>Телефон:</label><br>
                <input type="text" name="phone" value="{{ old('phone') }}" placeholder="+7..." style="width: 100%; padding: 8px;">
            </div>
            <div style="margin-bottom: 12px;">
                <label>Email:</label><br>
                <input type="email" name="email" value="{{ old('email') }}" style="width: 100%; padding: 8px;">
            </div>

            <button type="submit" class="btn-primary" style="width: 100%;">Далее</button>
        </form>

        <p style="margin-top: 15px; text-align: center;">
            Уже есть аккаунт? <a href="{{ url('/login') }}">Войти</a>
        </p>
    </div>
@endsection
