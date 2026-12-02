<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Показать форму входа
    public function showLogin()
    {
        return view('auth.login');
    }

    // Обработка входа (по логину, телефону или email)
    public function login(Request $request)
    {
        $request->validate([
            'login'    => 'required|string',
            'password' => 'required|string',
        ]);

        $loginInput = $request->input('login');
        $password   = $request->input('password');

        // Определяем, что ввел пользователь: email, телефон или логин
        $fieldType = filter_var($loginInput, FILTER_VALIDATE_EMAIL)
            ? 'email'
            : (preg_match('/^[0-9\+\-\(\)\s]+$/', $loginInput) ? 'phone' : 'login');

        if (Auth::attempt([$fieldType => $loginInput, 'password' => $password])) {
            $request->session()->regenerate();
            return redirect()->intended('/');
        }

        return back()->withErrors([
            'login' => 'Неверный логин, телефон, email или пароль.',
        ])->onlyInput('login');
    }

    // Показ 1-го шага
    public function showStep1()
    {
        return view('auth.register-step1');
    }

    // Обработка 1-го шага
    public function postStep1(Request $request)
    {
        $validated = $request->validate([
            'login' => 'required|string|max:255|unique:users',
            'phone' => 'nullable|string|max:20|unique:users',
            'email' => 'nullable|email|max:255|unique:users',
        ]);

        // Сохраняем данные первого шага в сессию
        $request->session()->put('registration_step1', $validated);

        return redirect()->route('register.step2');
    }

    // Показ 2-го шага
    public function showStep2(Request $request)
    {
        // Если пользователь зашел на 2-й шаг напрямую, возвращаем на 1-й
        if (!$request->session()->has('registration_step1')) {
            return redirect()->route('register');
        }

        return view('auth.register-step2');
    }

    // Обработка 2-го шага и создание пользователя
    public function postStep2(Request $request)
    {
        $step1Data = $request->session()->get('registration_step1');

        if (!$step1Data) {
            return redirect()->route('register');
        }

        $step2Data = $request->validate([
            'surname'    => 'required|string|max:255',
            'name'       => 'required|string|max:255',
            'patronymic' => 'nullable|string|max:255',
            'password'   => 'required|string|min:4|confirmed',
        ]);

        $user = User::create([
            'login'      => $step1Data['login'],
            'phone'      => $step1Data['phone'] ?? null,
            'email'      => $step1Data['email'] ?? null,
            'surname'    => $step2Data['surname'],
            'name'       => $step2Data['name'],
            'patronymic' => $step2Data['patronymic'] ?? null,
            'password'   => Hash::make($step2Data['password']),
            'role'       => 'user',
        ]);

        // Очищаем сессию и авторизуем пользователя
        $request->session()->forget('registration_step1');
        Auth::login($user);

       return redirect('/')->with('success', 'Регистрация прошла успешно!');
    }

    // Выход из системы
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }

        // Показать форму восстановления пароля
    public function showForgotPassword()
    {
        return view('auth.forgot-password');
    }

    // Обработка восстановления пароля
    public function resetPassword(Request $request)
    {
        $request->validate([
            'login'    => 'required|string',
            'surname'  => 'required|string',
            'name'     => 'required|string',
            'password' => 'required|string|min:4|confirmed',
        ]);

        $loginInput = trim($request->input('login'));

        // Ищем пользователя по логину, email или телефону
        $user = User::where('login', $loginInput)
            ->orWhere('email', $loginInput)
            ->orWhere('phone', $loginInput)
            ->first();

        // Проверяем совпадение фамилии и имени для подтверждения личности
        if (!$user || 
            mb_strtolower(trim($user->surname)) !== mb_strtolower(trim($request->surname)) || 
            mb_strtolower(trim($user->name)) !== mb_strtolower(trim($request->name))) {
            return back()->withErrors([
                'login' => 'Пользователь с указанными логином/телефоном/email и ФИО не найден.',
            ])->withInput($request->except('password', 'password_confirmation'));
        }

        // Обновляем пароль и сразу авторизовываем пользователя
        $user->update([
            'password' => Hash::make($request->password),
        ]);

        Auth::login($user);

        return redirect('/')->with('success', 'Пароль успешно восстановлен!');
    }
}
