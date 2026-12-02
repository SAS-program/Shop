@extends('layouts.app')

@section('title', 'Управление заказами — Чудо Обувь')
@section('header-title', 'Управление заказами')

@section('content')
    @if(session('success'))
        <div class="secondary-block" style="margin-bottom: 15px;">{{ session('success') }}</div>
    @endif

    <div style="margin-bottom: 15px;">
        <a href="{{ route('admin.orders.create') }}" class="btn-primary">+ Добавить новый заказ</a>
    </div>

    <table border="1" cellpadding="10" cellspacing="0" style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr>
                <th>№</th>
                <th>Дата заказа</th>
                <th>ФИО клиента</th>
                <th>Сумма</th>
                <th>Статус</th>
                <th>Действия</th>
            </tr>
        </thead>
        <tbody>
            @forelse($orders as $order)
                <tr>
                    <td style="text-align: center;">{{ $order->id }}</td>
                    <td style="text-align: center;">{{ $order->created_at->format('d.m.Y H:i') }}</td>
                    <td>{{ $order->client_surname }} {{ $order->client_name }} {{ $order->client_patronymic }}</td>
                    <td style="text-align: center;">{{ $order->total_price }} ₽</td>
                    <td style="text-align: center;"><strong>{{ $order->status }}</strong></td>
                    <td style="text-align: center; display: flex; justify-content: center; gap: 8px;">
                        <a href="{{ route('admin.orders.show', $order) }}" class="btn-primary">Состав</a>

                        <!-- Редактирование доступно ТОЛЬКО Администратору -->
                        @if(auth()->user()->role === 'admin')
                            <a href="{{ route('admin.orders.edit', $order) }}" class="btn-primary">Изменить</a>
                        @endif

                        <form action="{{ route('admin.orders.destroy', $order) }}" method="POST" style="margin: 0;" onsubmit="return confirm('Удалить заказ №{{ $order->id }}?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-primary" style="background: #ff8080; height: 45px; border: none;">Удалить</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" style="text-align: center;">Заказов пока нет.</td></tr>
            @endforelse
        </tbody>
    </table>
@endsection
