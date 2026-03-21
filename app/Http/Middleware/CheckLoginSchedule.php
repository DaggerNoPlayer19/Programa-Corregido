<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Carbon\Carbon;

class CheckLoginSchedule
{
    public function handle(Request $request, Closure $next)
    {
        // Hora actual (zona horaria del sistema)
        $now = Carbon::now();

        // Día de la semana (1 = lunes, 7 = domingo)
        $dayOfWeek = $now->dayOfWeekIso;

        // Hora actual en formato 24h
        $currentTime = $now->format('H:i');

        // Validar lunes a viernes
        if ($dayOfWeek < 1 || $dayOfWeek > 5) {
            return back()->withErrors([
                'email' => 'El sistema solo permite iniciar sesión de lunes a viernes.'
            ]);
        }

        // Validar horario 07:00 a 19:00
        if ($currentTime < '07:00' || $currentTime > '19:00') {
            return back()->withErrors([
                'email' => 'Horario permitido: lunes a viernes de 7:00 am a 7:00 pm.'
            ]);
        }

        return $next($request);
    }
}
