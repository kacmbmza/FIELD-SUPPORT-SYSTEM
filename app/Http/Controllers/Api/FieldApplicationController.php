<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\FieldApplication;
use App\Models\Placement;

class FieldApplicationController extends Controller
{
    public function approve($id, Request $request)
    {
        $application = FieldApplication::findOrFail($id);

        // 1. update application status
        $application->status = 'approved';
        $application->remarks = $request->remarks;
        $application->save();

        // 2. CREATE PLACEMENT AUTOMATICALLY
        $placement = Placement::create([
            'student_id' => $application->student_id,
            'organization_id' => $application->organization_id,
            'supervisor_id' => $request->supervisor_id, // assigned here
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'status' => 'active',
        ]);

        return response()->json([
            'message' => 'Application approved and placement created',
            'placement' => $placement
        ]);
    }

    public function reject($id, Request $request)
    {
        $application = FieldApplication::findOrFail($id);

        $application->status = 'rejected';
        $application->remarks = $request->remarks;
        $application->save();

        return response()->json([
            'message' => 'Application rejected'
        ]);
    }
}