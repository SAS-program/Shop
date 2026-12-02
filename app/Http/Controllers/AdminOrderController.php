<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminOrderController extends Controller
{
    // Список всех заказов
    public function index()
    {
        $orders = Order::with('items.variant.product')->orderBy('created_at', 'desc')->get();
        return view('admin.orders.index', compact('orders'));
    }

    // Состав конкретного заказа
    public function show(Order $order)
    {
        $order->load('items.variant.product');
        return view('admin.orders.show', compact('order'));
    }

    // Форма создания нового заказа (Менеджер + Админ)
    public function create()
    {
        $users = User::all();
        $variants = ProductVariant::with('product')->where('stock', '>', 0)->get();
        return view('admin.orders.create', compact('users', 'variants'));
    }

    // Сохранение нового заказа с списанием остатков
    public function store(Request $request)
    {
        $request->validate([
            'client_surname'    => 'required|string|max:100',
            'client_name'       => 'required|string|max:100',
            'client_patronymic' => 'nullable|string|max:100',
            'user_id'           => 'nullable|exists:users,id',
            'items'             => 'required|array|min:1',
            'items.*.variant_id'=> 'required|exists:product_variants,id',
            'items.*.quantity'  => 'required|integer|min:1',
        ]);

        try {
            DB::transaction(function () use ($request) {
                $totalPrice = 0;
                $preparedItems = [];

                foreach ($request->items as $row) {
                    $variant = ProductVariant::with('product')->lockForUpdate()->findOrFail($row['variant_id']);
                    $qty = (int) $row['quantity'];

                    if ($variant->stock < $qty) {
                        throw new \Exception("Недостаточно товара «{$variant->product->name}» (размер {$variant->size}). Доступно: {$variant->stock} шт.");
                    }

                    $price = $variant->product->price;
                    $totalPrice += $price * $qty;

                    $preparedItems[] = [
                        'variant_id' => $variant->id,
                        'quantity'   => $qty,
                        'price'      => $price,
                    ];

                    $variant->decrement('stock', $qty);
                }

                $order = Order::create([
                    'user_id'           => $request->user_id,
                    'client_surname'    => $request->client_surname,
                    'client_name'       => $request->client_name,
                    'client_patronymic' => $request->client_patronymic,
                    'total_price'       => $totalPrice,
                    'status'            => 'Новый',
                ]);

                foreach ($preparedItems as $item) {
                    $order->items()->create([
                        'product_variant_id' => $item['variant_id'],
                        'quantity'           => $item['quantity'],
                        'price_per_unit'     => $item['price'],
                    ]);
                }
            });

            return redirect()->route('admin.orders')->with('success', 'Заказ успешно создан!');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    // Форма редактирования заказа (Только Админ)
    public function edit(Order $order)
    {
        $order->load('items.variant.product');
        $variants = ProductVariant::with('product')->get();
        return view('admin.orders.edit', compact('order', 'variants'));
    }

    // Сохранение изменений заказа (Только Админ)
    public function update(Request $request, Order $order)
    {
        $validated = $request->validate([
            'client_surname'     => 'required|string|max:100',
            'client_name'        => 'required|string|max:100',
            'client_patronymic'  => 'nullable|string|max:100',
            'status'             => 'required|string|max:50',
            'items'              => 'required|array|min:1',
            'items.*.variant_id' => 'required|exists:product_variants,id',
            'items.*.quantity'   => 'required|integer|min:1',
        ]);

        try {
            DB::transaction(function () use ($validated, $order) {
                // 1. Если заказ не был отменён ранее — временно возвращаем старые позиции на склад
                if ($order->status !== 'Отменен') {
                    foreach ($order->items as $oldItem) {
                        ProductVariant::where('id', $oldItem->product_variant_id)
                            ->increment('stock', $oldItem->quantity);
                    }
                }

                // Удаляем старые строки заказа
                $order->items()->delete();

                $totalPrice = 0;

                // 2. Записываем обновлённый состав заказа
                foreach ($validated['items'] as $row) {
                    $variant = ProductVariant::with('product')->lockForUpdate()->findOrFail($row['variant_id']);
                    $qty = (int) $row['quantity'];

                    // Если новый статус не "Отменен" — проверяем наличие и списываем со склада
                    if ($validated['status'] !== 'Отменен') {
                        if ($variant->stock < $qty) {
                            throw new \Exception("Недостаточно товара «{$variant->product->name}» (размер {$variant->size}). Доступно: {$variant->stock} шт.");
                        }
                        $variant->decrement('stock', $qty);
                    }

                    $price = $variant->product->price;
                    $totalPrice += $price * $qty;

                    $order->items()->create([
                        'product_variant_id' => $variant->id,
                        'quantity'           => $qty,
                        'price_per_unit'     => $price,
                    ]);
                }

                // 3. Обновляем шапку заказа
                $order->update([
                    'client_surname'    => $validated['client_surname'],
                    'client_name'       => $validated['client_name'],
                    'client_patronymic' => $validated['client_patronymic'],
                    'status'            => $validated['status'],
                    'total_price'       => $totalPrice,
                ]);
            });

            return redirect()->route('admin.orders')->with('success', "Заказ №{$order->id} успешно обновлён!");
        } catch (\Exception $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    // Удаление заказа с возвратом остатков (Менеджер + Админ)
    public function destroy(Order $order)
    {
        DB::transaction(function () use ($order) {
            // Возвращаем остатки, если заказ ещё не был отменён
            if ($order->status !== 'Отменен') {
                foreach ($order->items as $item) {
                    ProductVariant::where('id', $item->product_variant_id)->increment('stock', $item->quantity);
                }
            }
            $order->items()->delete();
            $order->delete();
        });

        return redirect()->route('admin.orders')->with('success', 'Заказ удалён, остатки возвращены на склад.');
    }
}
