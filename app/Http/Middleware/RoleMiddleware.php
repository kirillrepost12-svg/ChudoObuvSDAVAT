<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Пропускает дальше только пользователей с одной из указанных ролей.
     * Использование в маршрутах: ->middleware('role:admin') или 'role:manager,admin'
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user || ! in_array($user->role, $roles, true)) {
            abort(403, 'Доступ запрещён');
        }

        return $next($request);
    }
}