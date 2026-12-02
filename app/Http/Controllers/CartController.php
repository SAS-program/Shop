<?php

namespace App\Http\Controllers;

use App\Models\ProductVariant;
use Illuminate\Http\Request;

class CartController extends Controller
{
    // Просмотр корзины
    public function index()
    {
        $cart = session()->get('cart', []);
        $total = 0;

        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        return view('cart.index', compact('cart', 'total'));
    }

    // Добавление в корзину
    public function add(Request $request)
    {
        $request->validate([
            'variant_id' => 'required|exists:product_variants,id',
            'quantity'   => 'nullable|integer|min:1',
        ]);

        $variant = ProductVariant::with('product')->findOrFail($request->variant_id);
        $qty = $request->input('quantity', 1);

        $cart = session()->get('cart', []);
        $currentQty = isset($cart[$variant->id]) ? $cart[$variant->id]['quantity'] : 0;

        // Проверка, чтобы не заказать больше, чем есть в наличии
        if ($currentQty + $qty > $variant->stock) {
            return back()->with('error', 'Недостаточно товара на складе (доступно: ' . $variant->stock . ' шт.)');
        }

        $cart[$variant->id] = [
            'variant_id'   => $variant->id,
            'product_id'   => $variant->product->id,
            'name'         => $variant->product->name,
            'manufacturer' => $variant->product->manufacturer,
            'size'         => $variant->size,
            'price'        => $variant->product->price,
            'image'        => $variant->product->image,
            'stock'        => $variant->stock,
            'quantity'     => $currentQty + $qty,
        ];

        session()->put('cart', $cart);

        return back()->with('success', 'Товар добавлен в корзину!');
    }

    // Изменение количества
    public function update(Request $request, $variantId)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$variantId])) {
            $newQty = (int) $request->input('quantity');
            $variant = ProductVariant::find($variantId);

            if ($newQty <= 0) {
                unset($cart[$variantId]);
            } elseif ($variant && $newQty <= $variant->stock) {
                $cart[$variantId]['quantity'] = $newQty;
            } else {
                return back()->with('error', 'Превышено доступное количество на складе.');
            }

            session()->put('cart', $cart);
        }

        return back()->with('success', 'Количество обновлено.');
    }

    // Удаление позиции из корзины
    public function remove($variantId)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$variantId])) {
            unset($cart[$variantId]);
            session()->put('cart', $cart);
        }

        return back()->with('success', 'Товар удален из корзины.');
    }

    public function clear()
    {
        session()->forget('cart');
    
        return back()->with('success', 'Корзина очищена.');
    }
}
