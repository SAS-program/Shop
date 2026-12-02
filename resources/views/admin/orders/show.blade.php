@extends('layouts.app')

@section('title', 'Состав заказа №' . $order->id)
@section('header-title', 'Состав заказа №' . $order->id)

@section('content')
    <div class="secondary-block" style="margin-bottom: 15px;">
        <p><strong>Дата заказа:</strong> {{ $order->created_at->format('d.m.Y H:i') }}</p>
        <p><strong>Клиент:</strong> {{ $order->client_surname }} {{ $order->client_name }} {{ $order->client_patronymic }}</p>
        <p><strong>Статус:</strong> {{ $order->status }}</p>
        <p><strong>Итоговая сумма:</strong> {{ $order->total_price }} ₽</p>
    </div>

    <table border="1" cellpadding="10" cellspacing="0" style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr>
                <th>Модель обуви</th>
                <th>Размер</th>
                <th>Цена за единицу</th>
                <th>Количество</th>
                <th>Сумма</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->items as $item)
                <tr>
                    <td>{{ $item->variant->product->name ?? 'Товар удалён' }}</td>
                    <td style="text-align: center;">{{ $item->variant->size ?? '-' }}</td>
                    <td style="text-align: center;">{{ $item->price_per_unit }} ₽</td>
                    <td style="text-align: center;">{{ $item->quantity }} шт.</td>
                    <td style="text-align: center;">{{ $item->price_per_unit * $item->quantity }} ₽</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div style="margin-top: 15px;">
        <a href="{{ route('admin.orders') }}" class="btn-primary">← Назад к списку заказов</a>
    </div>
@endsection
