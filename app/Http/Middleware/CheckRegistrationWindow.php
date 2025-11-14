<?php

namespace App\Http\Middleware;

use App\Models\Term;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRegistrationWindow
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $currentTerm = Term::where('is_active', true)->first();

        if (!$currentTerm) {
            return redirect()->route('student.dashboard')
                ->with('error', __('ui.no_active_term'));
        }

        if (!$currentTerm->isRegistrationOpen()) {
            return redirect()->route('student.dashboard')
                ->with('error', __('ui.registration_window_closed', [
                    'opens' => $currentTerm->registration_start->format('Y-m-d'),
                    'closes' => $currentTerm->registration_end->format('Y-m-d'),
                ]));
        }

        return $next($request);
    }
}
