<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsurePasswordChanged
{
    /**
     * Handle an incoming request.
     *
     * Force users with must_change_password flag to change their password
     * before accessing any other parts of the application.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Only check for authenticated users
        if (auth()->check()) {
            $user = auth()->user();

            // Check if user must change password
            if ($user->must_change_password) {
                // Allow access to password change routes and logout
                $allowedRoutes = [
                    'password.change',
                    'password.update',
                    'logout',
                    'student.logout',
                    'staff.logout',
                    'admin.logout',
                ];

                // Check if current route is allowed
                if (!$request->routeIs($allowedRoutes)) {
                    // Redirect to password change page
                    return redirect()->route('password.change')
                        ->with('warning', 'يجب عليك تغيير كلمة المرور المؤقتة قبل المتابعة')
                        ->with('info_en', 'You must change your temporary password before continuing');
                }
            }
        }

        return $next($request);
    }
}
