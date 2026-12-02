@extends('layouts.app')

@section('title', 'Редактирование заказа №' . $order->id)
@section('header-title', 'Редактирование заказа №' . $order->id)

@section('content')
    @if(session('error'))
        <div style="background: #ff8080; padding: 10px; margin-bottom: 15px;">{{ session('error') }}</div>
    @endif

    <form action="{{ route('admin.orders.update', $order) }}" method="POST" class="secondary-block">
        @csrf
        @method('PUT')

        <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 10px; margin-bottom: 12px;">
            <div>
                <label>Фамилия клиента *:</label><br>
                <input type="text" name="client_surname" value="{{ old('client_surname', $order->client_surname) }}" required style="width: 100%; padding: 8px;">
            </div>
            <div>
                <label>Имя клиента *:</label><br>
                <input type="text" name="client_name" value="{{ old('client_name', $order->client_name) }}" required style="width: 100%; padding: 8px;">
            </div>
            <div>
                <label>Отчество клиента:</label><br>
                <input type="text" name="client_patronymic" value="{{ old('client_patronymic', $order->client_patronymic) }}" style="width: 100%; padding: 8px;">
            </div>
        </div>

        <div style="margin-bottom: 15px; max-width: 300px;">
            <label>Статус заказа *:</label><br>
            <select name="status" style="width: 100%; padding: 8px;">
                @foreach(['Новый', 'В обработке', 'Готов к выдаче', 'Выполнен', 'Отменен'] as $st)
                    <option value="{{ $st }}" {{ $order->status === $st ? 'selected' : '' }}>{{ $st }}</option>
                @endforeach
            </select>
        </div>

        <h3>Состав заказа:</h3>
        <div id="editItemsContainer">
            @foreach($order->items as $index => $item)
                <div class="item-row" style="display: flex; gap: 10px; align-items: center; margin-bottom: 10px;">
                    <select name="items[{{ $index }}][variant_id]" required style="flex: 1; padding: 8px;">
                        @foreach($variants as $v)
                            <option value="{{ $v->id }}" {{ $item->product_variant_id == $v->id ? 'selected' : '' }}>
                                {{ $v->product->name }} — Размер {{ $v->size }} ({{ $v->product->price }} ₽, на складе: {{ $v->stock }} шт.)
                            </option>
                        @endforeach
                    </select>

                    <input type="number" name="items[{{ $index }}][quantity]" value="{{ $item->quantity }}" min="1" required style="width: 90px; padding: 8px;">

                    <button type="button" onclick="removeRow(this)" class="btn-primary" style="background: #ff8080; border: none; padding: 8px 12px;">✕</button>
                </div>
            @endforeach
        </div>

        <button type="button" id="addEditItemBtn" class="btn-primary" style="margin-bottom: 15px;">+ Добавить позицию</button><br>

        <button type="submit" class="btn-primary">Сохранить изменения</button>
        <a href="{{ route('admin.orders') }}" class="btn-primary">Отмена</a>
    </form>

        <script>
        let editRowIndex = document.querySelectorAll('#editItemsContainer .item-row').length;

        document.getElementById('addEditItemBtn').addEventListener('click', function() {
            const container = document.getElementById('editItemsContainer');
            const firstRow = container.querySelector('.item-row').cloneNode(true);
            firstRow.querySelector('select').name = `items[${editRowIndex}][variant_id]`;
            firstRow.querySelector('input').name = `items[${editRowIndex}][quantity]`;
            firstRow.querySelector('input').value = 1;
            container.appendChild(firstRow);
            editRowIndex++;
        });

        function removeRow(btn) {
            const rows = document.querySelectorAll('#editItemsContainer .item-row');
            if (rows.length > 1) {
                btn.closest('.item-row').remove();
            } else {
                alert('В заказе должна остаться хотя бы одна позиция.');
            }
        }
    </script>
@endsection
