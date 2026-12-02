@extends('layouts.app')

@section('title', 'Чудо Обувь — Каталог')
@section('header-title', 'Каталог товаров')

@section('content')

    @if(session('success'))
        <div class="secondary-block" style="margin-bottom: 15px;">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div style="background: #ff8080; padding: 10px; margin-bottom: 15px;">{{ session('error') }}</div>
    @endif
    
    <!-- 1. Поиск и фильтрация доступны ТОЛЬКО авторизованным пользователям -->
    @auth
        <form method="GET" action="{{ route('home') }}" class="secondary-block" style="display: flex; flex-direction: column; gap: 12px;">
            
            <!-- Верхний ряд: категории, подкатегории, производители, сортировка и сброс -->
            <div style="display: flex; flex-wrap: wrap; align-items: center; gap: 10px;">
                <select style="height: 40px; padding: 0 10px;" name="category">
                    <option value="">Все категории</option>
                    @foreach(\App\Models\Product::distinct()->pluck('category') as $category)
                        <option value="{{ $category }}" {{ request('category') == $category ? 'selected' : '' }}>
                            {{ $category }}
                        </option>
                    @endforeach
                </select>

                <select style="height: 40px; padding: 0 10px;" name="subcategory">
                    <option value="">Все подкатегории</option>
                    @foreach(\App\Models\Product::distinct()->pluck('subcategory') as $subcategory)
                        <option value="{{ $subcategory }}" {{ request('subcategory') == $subcategory ? 'selected' : '' }}>
                            {{ $subcategory }}
                        </option>
                    @endforeach
                </select>
            
                <select style="height: 40px; padding: 0 10px;" name="manufacturer">
                    <option value="">Все производители</option>
                    @foreach(\App\Models\Product::distinct()->pluck('manufacturer') as $manufacturer)
                        <option value="{{ $manufacturer }}" {{ request('manufacturer') == $manufacturer ? 'selected' : '' }}>
                            {{ $manufacturer }}
                        </option>
                    @endforeach
                </select>

                <select style="height: 40px; padding: 0 10px;" name="sort">
                    <option value="">Без сортировки</option>
                    <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Сначала дешевые</option>
                    <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Сначала дорогие</option>
                </select>

                <a class="btn-primary" href="{{ route('home') }}" style="height: 40px; display: inline-flex; align-items: center;">Сбросить</a>
            </div>

            <!-- Нижний ряд: поисковая строка на всю ширину и кнопка "Найти" в конце -->
            <div style="display: flex; gap: 10px; width: 100%;">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Поиск по названию или описанию..." 
                       style="flex: 1; height: 42px; padding: 0 12px;">
                <button type="submit" class="btn-primary" style="height: 42px; padding: 0 24px;">Найти</button>
            </div>

        </form>
    @endauth

    <!-- 2. Список товаров -->
    <div class="product-list">
        @forelse($products as $product)
            <!-- Подсветка #ff8080, если суммарный остаток по всем размерам <= 3 -->
            <div class="product-card {{ $product->total_stock <= 3 ? 'low-stock' : '' }}" 
                style="display: flex; flex-direction: column; justify-content: space-between;">
    
                <!-- Верхняя часть карточки (вся информация о товаре по ТЗ) -->
                <div>
                    <img src="{{ $product->image ? asset('storage/' . $product->image) : asset('images/picture.png') }}" 
                         alt="{{ $product->name }}" 
                         style="max-width: 100%; height: 180px; object-fit: contain;">
                
                    <h3>{{ $product->name }}</h3>
                    <p><strong>Категория:</strong> {{ $product->category }} ({{ $product->subcategory }})</p>
                    <p><strong>Производитель:</strong> {{ $product->manufacturer }}</p>
                    <p><strong>Состав:</strong> {{ $product->composition }}</p>
                    <p><strong>Описание:</strong> {{ $product->description }}</p>
                    <p><strong>Цена:</strong> {{ $product->price }} ₽</p>
                    <p><strong>Всего в наличии:</strong> {{ $product->total_stock }} шт.</p>
                
                    <!-- Доступные размеры -->
                    <div style="margin-bottom: 12px;">
                        <strong>Размеры:</strong>
                        @foreach($product->variants as $variant)
                            @if($variant->stock > 0)
                                <span>{{ $variant->size }} ({{ $variant->stock }} шт.)</span>
                            @endif
                        @endforeach
                    </div>
                </div>

                <!-- Нижняя часть карточки (всегда прижата к низу) -->
                @auth
                    @if($product->total_stock > 0)
                        <form action="{{ route('cart.add') }}" method="POST" style="margin-top: auto; padding-top: 10px;">
                            @csrf
                            <select name="variant_id" required style="height: 36px;">
                                @foreach($product->variants as $variant)
                                    @if($variant->stock > 0)
                                        <option value="{{ $variant->id }}">
                                            Размер {{ $variant->size }} ({{ $variant->stock }} шт.)
                                        </option>
                                    @endif
                                @endforeach
                            </select>
                        
                            <button type="submit" class="btn-primary">В корзину</button>
                        </form>
                    @else
                        <p style="color: gray; margin-top: auto; padding-top: 10px;">Нет в наличии</p>
                    @endif
                @endauth
            </div>

        @empty
            <p>Товаров в каталоге пока нет.</p>
        @endforelse
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const scrollPos = sessionStorage.getItem("catalogScrollPos");
            if (scrollPos !== null) {
                window.scrollTo(0, parseInt(scrollPos));
                sessionStorage.removeItem("catalogScrollPos");
            }

            document.querySelectorAll('form[action$="/cart/add"]').forEach(form => {
                form.addEventListener("submit", function() {
                    sessionStorage.setItem("catalogScrollPos", window.scrollY);
                });
            });
        });
    </script>
@endsection
