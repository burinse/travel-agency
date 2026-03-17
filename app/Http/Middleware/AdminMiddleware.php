<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // Ми точно знаємо, що пошта ttopboy228@gmail.com є в базі
        if (auth()->check() && auth()->user()->email === 'ttopboy228@gmail.com') {
            return $next($request);
        }

        abort(403, 'У ВАС НЕМАЄ ПРАВ ДОСТУПУ ДО АДМІН-ПАНЕЛІ.');
    }
}