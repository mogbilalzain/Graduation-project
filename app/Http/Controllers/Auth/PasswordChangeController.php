<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\TemporaryPasswordService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\Rules\Password;

class PasswordChangeController extends Controller
{
    protected TemporaryPasswordService $passwordService;

    public function __construct(TemporaryPasswordService $passwordService)
    {
        $this->passwordService = $passwordService;
        $this->middleware('auth');
    }

    /**
     * Show the password change form
     */
    public function showChangeForm(): View
    {
        $user = auth()->user();

        return view('auth.change-password', compact('user'));
    }

    /**
     * Update the user's password
     */
    public function update(Request $request): RedirectResponse
    {
        $user = auth()->user();

        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ], [
            'current_password.current_password' => 'كلمة المرور الحالية غير صحيحة',
            'password.confirmed' => 'تأكيد كلمة المرور غير متطابق',
        ]);

        // Update password and mark as changed
        $this->passwordService->markPasswordChanged($user, $request->password);

        // Determine redirect based on user role
        $redirectRoute = 'student.dashboard';
        if ($user->hasRole('admin')) {
            $redirectRoute = 'admin.dashboard';
        } elseif ($user->hasRole('staff')) {
            $redirectRoute = 'staff.dashboard';
        }

        return redirect()->route($redirectRoute)
            ->with('success', 'تم تغيير كلمة المرور بنجاح');
    }
}
