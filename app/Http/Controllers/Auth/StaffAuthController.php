<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\StaffLoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * Handle staff authentication (admin, registrar)
 * Supports login via email with role-based redirect
 */
class StaffAuthController extends Controller
{
    /**
     * Display the staff login form
     */
    public function showLoginForm(): View
    {
        return view('auth.staff-login');
    }

    /**
     * Authenticate staff login attempt
     * Only allows users with 'admin' or 'registrar' roles
     * Redirects based on role after successful authentication
     */
    public function login(StaffLoginRequest $request): RedirectResponse
    {
        $credentials = [
            'email' => $request->input('email'),
            'password' => $request->input('password'),
        ];

        $remember = $request->boolean('remember');

        // Attempt authentication
        if (Auth::attempt($credentials, $remember)) {
            $user = Auth::user();
            
            // Verify user has a staff role (admin or registrar)
            if (!$user->hasAnyRole(['admin', 'registrar'])) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return redirect()->route('staff.login')
                    ->withInput($request->only('email', 'remember'))
                    ->withErrors([
                        'email' => __('auth.staff.not_staff_role'),
                    ]);
            }

            // Regenerate session for security
            $request->session()->regenerate();

            // Redirect based on role
            if ($user->hasRole('admin')) {
                return redirect()->intended(route('admin.dashboard'))
                    ->with('success', __('auth.staff.login_success'));
            }

            if ($user->hasRole('registrar')) {
                return redirect()->intended(route('registrar.dashboard'))
                    ->with('success', __('auth.staff.login_success'));
            }

            // Fallback for other staff roles (if any)
            return redirect()->route('staff.login')
                ->with('error', __('auth.staff.role_not_supported'));
        }

        // Authentication failed
        return redirect()->route('staff.login')
            ->withInput($request->only('email', 'remember'))
            ->withErrors([
                'email' => __('auth.staff.failed'),
            ]);
    }

    /**
     * Log out the authenticated staff member
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('staff.login')
            ->with('success', __('auth.staff.logout_success'));
    }
}

