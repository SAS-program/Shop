@extends('layouts.app')

@section('title', 'Личный кабинет — Чудо Обувь')
@section('header-title', 'Личный кабинет')

@section('content')
<div style="max-width: 900px; margin: 20px auto; padding: 0 15px;">

    <!-- Уведомления об успехе или ошибках -->
    @if(session('success'))
        <div style="background-color: #D2F6E7; border: 1px solid #70B2AF; padding: 12px; border-radius: 5px; margin-bottom: 20px;">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div style="background-color: #ff8080; padding: 12px; border-radius: 5px; margin-bottom: 20px;">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div style="background-color: #ff8080; padding: 12px; border-radius: 5px; margin-bottom: 20px;">
            <ul style="margin-left: 20px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
        
        <!-- Блок 1: Редактирование данных -->
        <div class="secondary-block" style="display: flex; flex-direction: column;">
            <h2>Мои данные (Логин: {{ $user->login }})</h2>
            <form method="POST" action="{{ route('profile.update') }}" style="margin-top: 15px; flex: 1; display: flex; flex-direction: column;">
                @csrf
                @method('PUT')

                <div style="margin-bottom: 10px;">
                    <label>Фамилия *:</label><br>
                    <input type="text" name="surname" value="{{ old('surname', $user->surname) }}" required style="width: 100%; padding: 8px;">
                </div>

                <div style="margin-bottom: 10px;">
                    <label>Имя *:</label><br>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required style="width: 100%; padding: 8px;">
                </div>

                <div style="margin-bottom: 10px;">
                    <label>Отчество:</label><br>
                    <input type="text" name="patronymic" value="{{ old('patronymic', $user->patronymic) }}" style="width: 100%; padding: 8px;">
                </div>

                <div style="margin-bottom: 10px;">
                    <label>Email:</label><br>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" style="width: 100%; padding: 8px;">
                </div>

                <div style="margin-bottom: 15px;">
                    <label>Телефон:</label><br>
                    <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" style="width: 100%; padding: 8px;">
                </div>

                <button type="submit" class="btn-primary" style="margin-top: auto; align-self: flex-start;">Сохранить данные</button>
            </form>
        </div>

        <!-- Блок 2: Смена пароля -->
        <div class="secondary-block" style="display: flex; flex-direction: column;">
            <h2>Изменение пароля</h2>
            <form method="POST" action="{{ route('profile.password') }}" style="margin-top: 15px; flex: 1; display: flex; flex-direction: column;">
                @csrf
                @method('PUT')

                <div style="margin-bottom: 10px;">
                    <label>Текущий пароль *:</label><br>
                    <input type="password" name="current_password" required style="width: 100%; padding: 8px;">
                </div>

                <div style="margin-bottom: 10px;">
                    <label>Новый пароль *:</label><br>
                    <input type="password" name="password" required style="width: 100%; padding: 8px;">
                </div>

                <div style="margin-bottom: 15px;">
                    <label>Повторите новый пароль *:</label><br>
                    <input type="password" name="password_confirmation" required style="width: 100%; padding: 8px;">
                </div>

                <button type="submit" class="btn-primary" style="margin-top: auto; align-self: flex-start;">Изменить пароль</button>
            </form>
        </div>
    </div>

    <!-- Блок 3: История заказов -->
    <div class="secondary-block" style="margin-top: 20px;">
        <h2>История моих заказов</h2>
        @forelse($orders as $order)
            <div style="background: #FFFFFF; padding: 15px; border-radius: 5px; margin-top: 10px;">
                <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
                    <div>
                        <strong>Заказ №{{ $order->id }}</strong> от {{ $order->created_at->format('d.m.Y H:i') }} — 
                        Статус: <strong>{{ $order->status }}</strong> | Итого: <strong>{{ $order->total_price }} ₽</strong>
                    </div>

                    @if($order->status === 'Новый')
                        <form action="{{ route('orders.cancel', $order) }}" method="POST" style="margin: 0;" onsubmit="return confirm('Вы уверены, что хотите отменить заказ №{{ $order->id }}?');">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn-primary" style="background: #70B2AF; height: 35px; border: none; padding: 6px 12px;">
                                Отменить заказ
                            </button>
                        </form>
                    @elseif($order->status === 'Отменен')
                        <span style="background: #ff8080; color: #FFFFFF; padding: 6px 12px; border-radius: 4px; font-weight: bold;">Заказ отменён</span>
                    @endif
                </div>
                
                <ul style="margin-top: 10px; list-style: none; padding-left: 0;">
                    @foreach($order->items as $item)
                        @php
                            $product = $item->variant->product ?? null;
                        @endphp
                        <li style="display: flex; align-items: center; gap: 12px; margin-bottom: 8px; padding-bottom: 8px; border-bottom: 1px solid #eeeeee;">
                            <img src="{{ !empty($product?->image) ? asset('storage/' . $product->image) : asset('images/picture.png') }}"
                                 alt="{{ $product->name ?? 'Товар' }}"
                                 style="width: 50px; height: 50px; object-fit: contain;">
                            <div>
                                <strong>{{ $product->name ?? 'Товар' }}</strong> 
                                (Размер: {{ $item->variant->size ?? '-' }}) — 
                                {{ $item->quantity }} шт. × {{ $item->price_per_unit }} ₽
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>
        @empty
            <p style="margin-top: 10px;">У вас пока нет оформленных заказов.</p>
        @endforelse
    </div>

</div>
@endsection
