<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function showRegisterForm()
    {
        return view('register');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => [
                'required',
                'confirmed',
                'min:6',
                'max:20',
                'regex:/^(?=.*[А-Яа-яЁёA-Za-z])(?=.*\d)[^\s]+$/u',
            ],
        ], [
            'email.required' => 'Укажите email',
            'email.email'    => 'Некорректный email',
            'email.unique'   => 'Такой email уже зарегистрирован',
            'password.required'  => 'Укажите пароль',
            'password.confirmed' => 'Пароли не совпадают',
            'password.min'       => 'Пароль должен быть не короче 6 символов',
            'password.max'       => 'Пароль должен быть не длиннее 20 символов',
            'password.regex'     => 'Пароль должен содержать хотя бы одну букву и одну цифру',
        ]);

        $user = User::create([
            'email'    => $data['email'],
            'password' => $data['password'],
        ]);

        $user->createDefaultCatalogs();

        //$user->notify(new VerifyEmailNotification());

        Auth::login($user);

        return redirect()->route('home')->with('status', 'Аккаунт создан!');
    }

    /*
    public function verify(Request $request, User $user, string $hash)
    {
        if ($user->hasVerifiedEmail()) {
            return redirect('/')->with('status', 'Почта уже подтверждена');
        }

        if (sha1($user->email) !== $hash) {
            return redirect('/register')->withErrors([
                'email' => 'Ссылка недействительна',
            ]);
        }

        $user->markEmailAsVerified();

        Auth::login($user);

        return redirect('/')->with('status', 'Почта подтверждена!');
    }
    */
}
