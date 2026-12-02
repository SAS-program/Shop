@extends('layouts.app')

@section('title', 'Вход в систему — Чудо Обувь')
@section('header-title', 'Авторизация')

@section('content')
    <div style="max-width: 400px; margin: 40px auto;" class="secondary-block">
        
        <!-- Вывод ошибок, если данные неверные -->
        @if($errors->any())
            <div style="background-color: #ff8080; padding: 10px; border-radius: 5px; margin-bottom: 15px;">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ url('/login') }}">
            @csrf

            <div style="margin-bottom: 15px;">
                <label for="login">Логин, телефон или Email:</label><br>
                <input type="text" id="login" name="login" value="{{ old('login') }}" required style="width: 100%; padding: 8px;">
            </div>

            <div style="margin-bottom: 20px;">
                <label for="password">Пароль:</label><br>
                <input type="password" id="password" name="password" required style="width: 100%; padding: 8px;">
            </div>

            <button type="submit" class="btn-primary" style="width: 100%;">Войти</button>

            <p style="margin-top: 15px; text-align: center;">
                <a href="{{ route('password.request') }}">Забыли пароль?</a>
            </p>
        </form>
    </div>
@endsection
