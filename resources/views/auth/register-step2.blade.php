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
       
        <form method="POST" action="{{ route('register.step2.post') }}">
            @csrf            <div style="margin-bottom: 12px;">
                <label>Фамилия *:</label><br>
                <input type="text" name="surname" value="{{ old('surname') }}" required style="width: 100%; padding: 8px;">
            </div>            <div style="margin-bottom: 12px;">
                <label>Имя *:</label><br>
                <input type="text" name="name" value="{{ old('name') }}" required style="width: 100%; padding: 8px;">
            </div>            <div style="margin-bottom: 12px;">
                <label>Отчество:</label><br>
                <input type="text" name="patronymic" value="{{ old('patronymic') }}" style="width: 100%; padding: 8px;">
            </div>            <div style="margin-bottom: 12px;">
                <label>Пароль *:</label><br>
                <input type="password" name="password" required style="width: 100%; padding: 8px;">
            </div>            <div style="margin-bottom: 20px;">
                <label>Подтвердите пароль *:</label><br>
                <input type="password" name="password_confirmation" required style="width: 100%; padding: 8px;">
            </div>            <button type="submit" class="btn-primary" style="width: 100%;">Зарегистрироваться</button>
        </form>

        <p style="margin-top: 15px; text-align: center;">
            Уже есть аккаунт? <a href="{{ url('/login') }}">Войти</a>
        </p>
    </div>
@endsection
