<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/** Inicia sesión con el primer cliente, también en la API, para que no tengas que registrarte. */
class LoginFirstCustomer
{
    public function handle(Request $request, Closure $next): Response
    {
        Auth::onceUsingId(1);

        return $next($request);
    }
}
