@extends('layouts.app')

@section('title', 'Восстановление пароля — Чудо Обувь')
@section('header-title', 'Восстановление пароля')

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

        <form method="POST" action="{{ route('password.update.guest') }}">
            @csrf

            <div style="margin-bottom: 12px;">
                <label>Логин, телефон или Email *:</label><br>
                <input type="text" name="login" value="{{ old('login') }}" required style="width: 100%; padding: 8px;">
            </div>

            <div style="margin-bottom: 12px;">
                <label>Ваша фамилия (для подтверждения) *:</label><br>
                <input type="text" name="surname" value="{{ old('surname') }}" required style="width: 100%; padding: 8px;">
            </div>

            <div style="margin-bottom: 12px;">
                <label>Ваше имя (для подтверждения) *:</label><br>
                <input type="text" name="name" value="{{ old('name') }}" required style="width: 100%; padding: 8px;">
            </div>

            <div style="margin-bottom: 12px;">
                <label>Новый пароль *:</label><br>
                <input type="password" name="password" required style="width: 100%; padding: 8px;">
            </div>

            <div style="margin-bottom: 20px;">
                <label>Повторите новый пароль *:</label><br>
                <input type="password" name="password_confirmation" required style="width: 100%; padding: 8px;">
            </div>

            <button type="submit" class="btn-primary" style="width: 100%;">Сбросить пароль</button>
        </form>

        <p style="margin-top: 15px; text-align: center;">
            Вспомнили пароль? <a href="{{ route('login') }}">Войти</a>
        </p>
    </div>
@endsection
