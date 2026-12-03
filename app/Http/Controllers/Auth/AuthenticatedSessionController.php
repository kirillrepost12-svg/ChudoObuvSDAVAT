<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Illuminate\Validation\ValidationException;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
      public function store(Request $request): RedirectResponse
    {
        // 1. Валидация входящих данных
        $request->validate([
            'email' => ['required', 'string'], // сюда приходит логин/телефон/email
            'password' => ['required', 'string'],
        ]);

        // 2. Определяем, по какому полю искать (логин, телефон или email)
        $login = $request->input('email');
        
        if (filter_var($login, FILTER_VALIDATE_EMAIL)) {
            $field = 'email';
        } elseif (preg_match('/^\+?\d{7,}$/', $login)) {
            $field = 'phone';
        } else {
            $field = 'name'; // "логин" в нашей базе — это поле name
        }

        // 3. Пытаемся авторизовать
        if (! Auth::attempt([$field => $login, 'password' => $request->input('password')], $request->boolean('remember'))) {
            throw ValidationException::withMessages([
                'email' => trans('auth.failed'),
            ]);
        }

        // 4. Защита сессии и редирект
        $request->session()->regenerate();

        // Редиректим на каталог, так как dashboard мы удалили
        return redirect()->intended(route('catalog', absolute: false));
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
