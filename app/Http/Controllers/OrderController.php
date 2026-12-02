<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\ProductVariant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function store(Request $request)
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Ваша корзина пуста.');
        }

        try {
            DB::transaction(function () use ($cart) {
                $totalPrice = 0;

                // Проверяем актуальные остатки на складе и считаем итоговую сумму
                foreach ($cart as $variantId => $item) {
                    $variant = ProductVariant::lockForUpdate()->findOrFail($variantId);

                    if ($variant->stock < $item['quantity']) {
                        throw new \Exception("Недостаточно товара «{$item['name']}» (размер {$item['size']}) на складе.");
                    }

                    $totalPrice += $item['price'] * $item['quantity'];
                }

                $user = Auth::user();

                // Создаем заказ с ФИО текущего пользователя
                $order = Order::create([
                    'user_id'           => $user->id,
                    'client_surname'    => $user->surname,
                    'client_name'       => $user->name,
                    'client_patronymic' => $user->patronymic,
                    'total_price'       => $totalPrice,
                    'status'            => 'Новый',
                ]);

                // Сохраняем товарные позиции заказа и уменьшаем остатки
                foreach ($cart as $variantId => $item) {
                    $order->items()->create([
                        'product_variant_id' => $variantId,
                        'quantity'           => $item['quantity'],
                        'price_per_unit'     => $item['price'],
                    ]);

                    ProductVariant::where('id', $variantId)->decrement('stock', $item['quantity']);
                }
            });

            // Очищаем корзину после успешного оформления заказа
            session()->forget('cart');

            return redirect()->route('profile')->with('success', 'Заказ успешно оформлен!');

        } catch (\Exception $e) {
            return redirect()->route('cart.index')->with('error', $e->getMessage());
        }
    }

    public function cancel(Order $order)
    {
        // Проверяем, что заказ принадлежит текущему пользователю
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        // Отменить можно только новый заказ
        if ($order->status !== 'Новый') {
            return back()->with('error', 'Этот заказ уже нельзя отменить.');
        }

        DB::transaction(function () use ($order) {
            // Возвращаем товары обратно на склад
            foreach ($order->items as $item) {
                if ($item->product_variant_id) {
                    ProductVariant::where('id', $item->product_variant_id)
                        ->increment('stock', $item->quantity);
                }
            }

            // Меняем статус заказа на "Отменен"
            $order->update(['status' => 'Отменен']);
        });

        return back()->with('success', "Заказ №{$order->id} отменён, товары возвращены в наличие.");
    }
}
