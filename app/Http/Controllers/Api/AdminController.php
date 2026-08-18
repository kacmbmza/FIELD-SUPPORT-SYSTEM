<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Student;
use App\Models\Placement;
use App\Models\FieldApplication;
use App\Models\Organization;
use App\Models\Supervisor;
use App\Models\Evaluation;

class AdminController extends Controller
{
    public function dashboard()
    {
        return response()->json([
            'students' => Student::count(),
            'users' => User::count(),
            'placements' => Placement::count(),
            'applications' => FieldApplication::count(),
            'organizations' => Organization::count(),
            'supervisors' => Supervisor::count(),
            'evaluations' => Evaluation::count(),

            'pending_applications' => FieldApplication::where('status', 'pending')->count(),
            'active_placements' => Placement::where('status', 'active')->count(),
        ]);
    }

    public function studentReport($id)
    {
        $student = Student::with([
            'placements.organization',
            'placements.supervisor',
            'logbooks',
            'evaluations'
        ])->findOrFail($id);

        return response()->json([
            'student' => $student
        ]);
    }

    public function allStudentsReport()
    {
        return Student::with('placements')
            ->get();
    }

    public function organizationReport($id)
    {
        $org = Organization::with([
            'placements.student',
            'supervisors'
        ])->findOrFail($id);

        return response()->json($org);
    }

    public function insights()
    {
        return response()->json([
            'most_active_org' => Organization::withCount('placements')
                ->orderBy('placements_count', 'desc')
                ->first(),

            'top_students' => Student::withCount('evaluations')
                ->orderBy('evaluations_count', 'desc')
                ->take(5)
                ->get(),

            'most_active_supervisors' => Supervisor::withCount('placements')
                ->orderBy('placements_count', 'desc')
                ->take(5)
                ->get(),
        ]);
    }
}