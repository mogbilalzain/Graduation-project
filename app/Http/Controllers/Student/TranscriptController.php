<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Services\GpaCalculationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Barryvdh\DomPDF\Facade\Pdf;

/**
 * TASK-019: Transcript Generation
 * Generate and download academic transcripts
 */
class TranscriptController extends Controller
{
    private GpaCalculationService $gpaService;

    public function __construct(GpaCalculationService $gpaService)
    {
        $this->gpaService = $gpaService;
    }

    /**
     * Display transcript view
     */
    public function show(): View
    {
        $student = Auth::user()->student;
        $transcriptData = $this->gpaService->getTranscriptData($student);

        return view('student.transcript.show', compact('transcriptData'));
    }

    /**
     * Download transcript as PDF
     */
    public function download()
    {
        $student = Auth::user()->student;
        $transcriptData = $this->gpaService->getTranscriptData($student);

        $pdf = Pdf::loadView('student.transcript.pdf', compact('transcriptData'));
        
        $filename = 'transcript_' . $student->student_id . '_' . now()->format('Y-m-d') . '.pdf';

        return $pdf->download($filename);
    }
}

