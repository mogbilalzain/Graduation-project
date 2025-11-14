<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\StudentLoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * Handle student authentication
 * Supports login via email or student_id with role verification
 */
class StudentLoginController extends Controller
{
    /**
     * Display the student login form
     */
    public function showLoginForm(): View
    {
        return view('auth.student.login');
    }

    /**
     * Authenticate student login attempt
     * Accepts either email or student_number (student_id)
     * Verifies user has 'student' role
     */
    public function login(StudentLoginRequest $request): RedirectResponse
    {
        $loginInput = $request->input('login');
        $password = $request->input('password');
        $remember = $request->boolean('remember');

        $user = null;

        // Check if login input is a student ID (numeric)
        if (preg_match('/^\d+$/', $loginInput)) {
            // Try to find user by student_id
            $student = \App\Models\Student::where('student_id', $loginInput)->first();
            if ($student) {
                $user = $student->user;
            }
        }

        // If not found by student_id, try email
        if (!$user) {
            $user = \App\Models\User::where('email', $loginInput)->first();
        }

        // If user found, attempt password verification and role check
        if ($user && Auth::attempt(['email' => $user->email, 'password' => $password], $remember)) {
            // Verify user has student role
            if (!$user->hasRole('student')) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return redirect()->route('student.login')
                    ->withInput($request->only('login', 'remember'))
                    ->withErrors([
                        'login' => __('auth.student.not_student_role'),
                    ]);
            }

            // Regenerate session for security
            $request->session()->regenerate();

            return redirect()->intended(route('student.dashboard'))
                ->with('success', __('auth.student.login_success'));
        }

        // Authentication failed
        return redirect()->route('student.login')
            ->withInput($request->only('login', 'remember'))
            ->withErrors([
                'login' => __('auth.student.failed'),
            ]);
    }

    /**
     * Log out the authenticated student
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('student.login')
            ->with('success', __('auth.student.logout_success'));
    }
}
