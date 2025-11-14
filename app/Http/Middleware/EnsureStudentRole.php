<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Ensure authenticated user has 'student' role
 * Redirect non-students to login with error message
 */
class EnsureStudentRole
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
            return redirect()->route('student.login')
                ->with('error', __('auth.student.must_login'));
        }

        // Check if user has student role
        if (!Auth::user()->hasRole('student')) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('student.login')
                ->with('error', __('auth.student.not_student_role'));
        }

        return $next($request);
    }
}
