@extends('layouts.app')

@section('title', 'Новый заказ — Чудо Обувь')
@section('header-title', 'Создание нового заказа')

@section('content')
    @if(session('error'))
        <div style="background: #ff8080; padding: 10px; margin-bottom: 15px;">{{ session('error') }}</div>
    @endif

    <form action="{{ route('admin.orders.store') }}" method="POST" class="secondary-block">
        @csrf

        <div style="margin-bottom: 10px;">
            <label>Привязать к пользователю (необязательно):</label><br>
            <select name="user_id" id="userSelect" style="width: 100%; padding: 8px;">
                <option value="">— Ввести ФИО вручную —</option>
                @foreach($users as $u)
                    <option value="{{ $u->id }}" data-surname="{{ $u->surname }}" data-name="{{ $u->name }}" data-patronymic="{{ $u->patronymic }}">
                        {{ $u->surname }} {{ $u->name }} {{ $u->patronymic }} ({{ $u->login }})
                    </option>
                @endforeach
            </select>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 10px; margin-bottom: 15px;">
            <div>
                <label>Фамилия *:</label><br>
                <input type="text" name="client_surname" id="surnameInput" required style="width: 100%; padding: 8px;">
            </div>
            <div>
                <label>Имя *:</label><br>
                <input type="text" name="client_name" id="nameInput" required style="width: 100%; padding: 8px;">
            </div>
            <div>
                <label>Отчество:</label><br>
                <input type="text" name="client_patronymic" id="patronymicInput" style="width: 100%; padding: 8px;">
            </div>
        </div>

        <h3>Товарные позиции:</h3>
        <div id="itemsContainer">
            <div class="item-row" style="display: flex; gap: 10px; margin-bottom: 10px;">
                <select name="items[0][variant_id]" required style="flex: 1; padding: 8px;">
                    @foreach($variants as $v)
                        <option value="{{ $v->id }}">
                            {{ $v->product->name }} — Размер {{ $v->size }} ({{ $v->product->price }} ₽, ост: {{ $v->stock }} шт.)
                        </option>
                    @endforeach
                </select>
                <input type="number" name="items[0][quantity]" value="1" min="1" required style="width: 90px; padding: 8px;">
            </div>
        </div>

        <button type="button" id="addItemBtn" class="btn-primary" style="margin-bottom: 15px;">+ Ещё позицию</button><br>

        <button type="submit" class="btn-primary">Сохранить заказ</button>
        <a href="{{ route('admin.orders') }}" class="btn-primary">Отмена</a>
    </form>

    <script>
        // Автоподстановка ФИО при выборе клиента из списка
        document.getElementById('userSelect').addEventListener('change', function() {
            const opt = this.options[this.selectedIndex];
            document.getElementById('surnameInput').value = opt.dataset.surname || '';
            document.getElementById('nameInput').value = opt.dataset.name || '';
            document.getElementById('patronymicInput').value = opt.dataset.patronymic || '';
        });

        // Добавление новой строки товара
        let rowIndex = 1;
        document.getElementById('addItemBtn').addEventListener('click', function() {
            const container = document.getElementById('itemsContainer');
            const firstRow = container.querySelector('.item-row').cloneNode(true);
            firstRow.querySelector('select').name = `items[${rowIndex}][variant_id]`;
            firstRow.querySelector('input').name = `items[${rowIndex}][quantity]`;
            firstRow.querySelector('input').value = 1;
            container.appendChild(firstRow);
            rowIndex++;
        });
    </script>
@endsection
