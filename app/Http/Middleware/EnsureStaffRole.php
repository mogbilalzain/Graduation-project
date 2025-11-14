<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Ensure authenticated user has a staff role (admin or registrar)
 * Redirect non-staff users to staff login with error message
 */
class EnsureStaffRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check if user is authenticated
        if (!Auth::check()) {
            return redirect()->route('staff.login')
                ->with('error', __('auth.staff.must_login'));
        }

        // Check if user has a staff role (admin or registrar)
        if (!Auth::user()->hasAnyRole(['admin', 'registrar'])) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('staff.login')
                ->with('error', __('auth.staff.not_staff_role'));
        }

        return $next($request);
    }
}

