<?php

namespace App\Http\Middleware;

use App\Services\GraduationService;
use App\Services\DegreeAuditService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckGraduationEligibility
{
    protected $graduationService;

    public function __construct(GraduationService $graduationService)
    {
        $this->graduationService = $graduationService;
    }

    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $student = auth()->user()->student;

        $eligibility = $this->graduationService->checkEligibility($student);

        if (!$eligibility['eligible']) {
            $message = __('ui.not_eligible_for_graduation');
            
            if (!empty($eligibility['pending_requirements'])) {
                $message .= "\n\n" . __('ui.pending_requirements') . ":";
                foreach ($eligibility['pending_requirements'] as $req) {
                    $message .= "\n• " . ($req['details'] ?? $req['type']);
                }
            }

            return redirect()->route('student.graduation.check-eligibility')
                ->with('error', $message);
        }

        return $next($request);
    }
}
