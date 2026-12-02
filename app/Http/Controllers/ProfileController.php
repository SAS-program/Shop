<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    // Страница профиля + история заказов
    public function index()
    {
        $user = Auth::user();
        $orders = $user->orders()->with('items.variant.product')->latest()->get();

        return view('profile.index', compact('user', 'orders'));
    }

    // Редактирование личных данных (ФИО, email, телефон)
    public function update(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'surname'    => 'required|string|max:255',
            'name'       => 'required|string|max:255',
            'patronymic' => 'nullable|string|max:255',
            'email'      => 'nullable|email|max:255|unique:users,email,' . $user->id,
            'phone'      => 'nullable|string|max:20|unique:users,phone,' . $user->id,
        ]);

        $user->update($validated);

        return back()->with('success', 'Личные данные успешно обновлены!');
    }

    // Изменение пароля
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required|current_password',
            'password'         => 'required|string|min:4|confirmed',
        ]);

        Auth::user()->update([
            'password' => Hash::make($request->password),
        ]);

        return back()->with('success', 'Пароль успешно изменён!');
    }
}
