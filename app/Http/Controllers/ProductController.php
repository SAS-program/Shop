<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        // Загружаем товары вместе с их размерами и остатками
        $query = Product::with('variants');

        // Фильтрация, поиск и сортировка доступны ТОЛЬКО авторизованным (по ТЗ)
        if (Auth::check()) {
            // 1. Поиск по наименованию или описанию
            if ($request->filled('search')) {
                $search = $request->input('search');
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('description', 'like', "%{$search}%");
                });
            }

            // 2. Фильтрация по категории
            if ($request->filled('category')) {
                $query->where('category', $request->input('category'));
            }

            // 3. Фильтрация по производителю
            if ($request->filled('manufacturer')) {
                $query->where('manufacturer', $request->input('manufacturer'));
            }

            // 4. Сортировка по цене
            if ($request->input('sort') === 'price_asc') {
                $query->orderBy('price', 'asc');
            } elseif ($request->input('sort') === 'price_desc') {
                $query->orderBy('price', 'desc');
            }

            // Фильтрация по подкатегории
            if ($request->filled('subcategory')) {
                $query->where('subcategory', $request->input('subcategory'));
            }
        }

        $products = $query->get();

        // Передаем товары в Blade-шаблон
        return view('products.index', compact('products'));
    }
}
