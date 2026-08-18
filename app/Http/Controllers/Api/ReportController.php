<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Student;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    public function studentReportPDF($id)
    {
        $student = Student::with([
            'placements.organization',
            'placements.supervisor',
            'logbooks',
            'evaluations'
        ])->findOrFail($id);

        $pdf = Pdf::loadView('reports.student', [
            'student' => $student
        ]);

        return $pdf->download('student-report.pdf');
    }
}