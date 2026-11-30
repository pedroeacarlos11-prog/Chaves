<?php

namespace App\Http\Middleware;

use App\Models\TokenUsuario;
use App\Models\Usuario;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class LogadoWebMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::guard('web')->check()) {
            return $next($request);
        }

        $usuarioId = $request->cookie('usuario_id');
        $token = $request->cookie('token');

        if (! $usuarioId || ! $token) {
            return $this->redirectToLogin();
        }

        $tokenUsuario = TokenUsuario::query()
            ->where('usuario_id', $usuarioId)
            ->where('token', $token)
            ->where('valido_ate', '>', Carbon::now())
            ->first();
        $usuario = Usuario::query()->find($usuarioId);

        if (! $tokenUsuario || ! $usuario) {
            return $this->redirectToLogin();
        }

        $request->attributes->set('usuario', $usuario);

        return $next($request);
    }

    private function redirectToLogin(): Response
    {
        return redirect()
            ->route('login')
            ->withCookie(cookie()->forget('usuario_id'))
            ->withCookie(cookie()->forget('token'));
    }
}
