<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckAcademicStanding
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $student = auth()->user()->student;

        if (!$student->canRegister()) {
            $message = match ($student->academic_standing) {
                'suspension' => __('ui.registration_suspended'),
                'probation' => __('ui.registration_probation_warning'),
                default => __('ui.registration_not_allowed'),
            };

            return redirect()->route('student.grades.academic-standing')
                ->with('error', $message);
        }

        return $next($request);
    }
}
