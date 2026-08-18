<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Placement;

class SupervisorController extends Controller
{
    public function myStudents(Request $request)
    {
        $supervisor = $request->user()->supervisor;

        $placements = Placement::with('student')
            ->where('supervisor_id', $supervisor->id)
            ->get();

        return response()->json([
            'students' => $placements
        ]);
    }

    public function studentLogbooks($studentId, Request $request)
    {
        $supervisor = $request->user()->supervisor;

        $logbooks = \App\Models\Logbook::where('student_id', $studentId)
            ->whereHas('placement', function ($q) use ($supervisor) {
                $q->where('supervisor_id', $supervisor->id);
            })
            ->get();

        return response()->json([
            'logbooks' => $logbooks
        ]);
    }

    public function submitEvaluation(Request $request, $placementId)
    {
        $request->validate([
            'attendance_score' => 'required',
            'punctuality_score' => 'required',
            'performance_score' => 'required',
            'communication_score' => 'required',
            'comments' => 'nullable'
        ]);

        $placement = \App\Models\Placement::findOrFail($placementId);

        $total = (
            $request->attendance_score +
            $request->punctuality_score +
            $request->performance_score +
            $request->communication_score
        ) / 4;

        $evaluation = \App\Models\Evaluation::create([
            'student_id' => $placement->student_id,
            'placement_id' => $placement->id,
            'supervisor_id' => $placement->supervisor_id,
            'attendance_score' => $request->attendance_score,
            'punctuality_score' => $request->punctuality_score,
            'performance_score' => $request->performance_score,
            'communication_score' => $request->communication_score,
            'total_score' => $total,
            'comments' => $request->comments,
            'result' => $total >= 50 ? 'pass' : 'fail'
        ]);

        return response()->json([
            'message' => 'Evaluation submitted',
            'evaluation' => $evaluation
        ]);
    }
}