@extends('layouts.app')

@section('title', 'Чудо Обувь — Корзина')
@section('header-title', 'Корзина')

@section('content')
    @if(session('success'))
        <div class="secondary-block" style="margin-bottom: 15px;">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div style="background: #ff8080; padding: 10px; margin-bottom: 15px;">{{ session('error') }}</div>
    @endif

    @if(count($cart) > 0)
        <table border="1" cellpadding="10" cellspacing="0" style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="height: 45px; background: #70B2AF; color: #FFFFFF">
                    <th style="text-align: center;">Товар</th>
                    <th style="text-align: center;">Размер</th>
                    <th style="text-align: center;">Цена</th>
                    <th style="text-align: center;">Количество</th>
                    <th style="text-align: center;">Сумма</th>
                    <th style="text-align: center;">Действие</th>
                </tr>
            </thead>
            <tbody>
                @foreach($cart as $id => $item)
                    <tr>
                        <td>
                            <div style="display: flex; align-items: center; gap: 12px;">
                                <img src="{{ !empty($item['image']) ? asset('storage/' . $item['image']) : asset('images/picture.png') }}"
                                     alt="{{ $item['name'] }}"
                                     style="width: 60px; height: 60px; object-fit: contain;">
                                <span>{{ $item['name'] }} ({{ $item['manufacturer'] }})</span>
                            </div>
                        </td>
                        <td style="text-align: center;">{{ $item['size'] }}</td>
                        <td style="text-align: center;">{{ $item['price'] }} ₽</td>
                        <td style="text-align: center;">
                            <div style="display: inline-flex; align-items: center; justify-content: center; gap: 8px;">
                                <!-- Кнопка уменьшения "<" -->
                                <form action="{{ route('cart.update', $id) }}" method="POST" style="margin: 0;">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="quantity" value="{{ $item['quantity'] - 1 }}">
                                    <button type="submit" class="btn-primary" style="padding: 4px 10px;">&lt;</button>
                                </form>

                                <!-- Текущее количество -->
                                <span style="min-width: 24px; text-align: center; font-weight: bold;">
                                    {{ $item['quantity'] }}
                                </span>

                                <!-- Кнопка увеличения ">" -->
                                <form action="{{ route('cart.update', $id) }}" method="POST" style="margin: 0;">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="quantity" value="{{ $item['quantity'] + 1 }}">
                                    <button type="submit" class="btn-primary" style="padding: 4px 10px;" 
                                            {{ $item['quantity'] >= $item['stock'] ? 'disabled' : '' }}>
                                        &gt;
                                    </button>
                                </form>
                            </div>
                        </td>
                        <td style="text-align: center;">{{ $item['price'] * $item['quantity'] }} ₽</td>
                        <td style="text-align: center;">
                            <form action="{{ route('cart.remove', $id) }}" method="POST" style="margin: 0;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" title="Удалить" style="background: #ff8080; border: none; padding: 6px 8px; border-radius: 4px; cursor: pointer; display: inline-flex; align-items: center; justify-content: center;">
                                    <svg xmlns="http://w3.org" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#FFFFFF" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <polyline points="3 6 5 6 21 6"></polyline>
                                        <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                        <line x1="10" y1="11" x2="10" y2="17"></line>
                                        <line x1="14" y1="11" x2="14" y2="17"></line>
                                    </svg>
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <h3 style="margin-top: 20px; margin-bottom: 15px;">Итого: {{ $total }} ₽</h3>

        <div style="display: flex; align-items: center; gap: 15px; margin-top: 15px;">
            <form action="{{ route('orders.store') }}" method="POST" style="margin: 0;">
                @csrf
                <button type="submit" class="btn-primary" style="height: 45px;">Оформить заказ</button>
            </form>
        
            <a href="{{ route('home') }}" class="btn-primary">Продолжить покупки</a>
        
            <form action="{{ route('cart.clear') }}" method="POST" style="margin: 0;" onsubmit="return confirm('Очистить всю корзину?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn-primary" style="background: #ff8080; height: 45px; border: none;">
                    Очистить корзину
                </button>
            </form>
        </div>

    @else
        <p style="margin-top: 16px; margin-bottom: 16px;">Ваша корзина пуста.</p>
        <a href="{{ route('home') }}" class="btn-primary">Перейти в каталог</a>
    @endif
@endsection
