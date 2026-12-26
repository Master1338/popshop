<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    private array $messages = [
        'required' => 'Поле «:attribute» обязательно для заполнения.',
        'email' => 'Введите корректный email.',
        'unique' => 'Такой :attribute уже зарегистрирован.',
        'min' => 'Минимальная длина поля «:attribute» — :min символов.',
        'confirmed' => 'Пароли не совпадают.',
    ];

    private array $attributes = [
        'name' => 'Имя',
        'email' => 'email',
        'password' => 'Пароль',
    ];

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ], $this->messages, $this->attributes);

        $user = User::create($data);
        Auth::login($user);

        return redirect()->route('catalog');
    }

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ], $this->messages, $this->attributes);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect()->intended(route('catalog'));
        }

        return back()
            ->withErrors(['email' => 'Неверный email или пароль.'])
            ->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('catalog');
    }
}