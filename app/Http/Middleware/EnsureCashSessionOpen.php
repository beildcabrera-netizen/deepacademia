<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Core\CashSession;

class EnsureCashSessionOpen
{
    public function handle(Request $request, Closure $next): Response
    {
        $sesionAbierta = CashSession::where('status', 'open')->first();

        if (!$sesionAbierta) {
            return redirect()->route('caja.apertura')
                ->with('error', 'Debes abrir una sesión de caja antes de realizar operaciones.');
        }

        view()->share('sesionCajaActiva', $sesionAbierta);

        return $next($request);
    }
}
