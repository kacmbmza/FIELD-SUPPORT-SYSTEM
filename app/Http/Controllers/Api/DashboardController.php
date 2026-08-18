<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        if ($user->role->name === 'admin') {

            return response()->json([
                'dashboard' => 'admin',
                'message' => 'Welcome Admin',
                'user' => $user
            ]);
        }

        if ($user->role->name === 'coordinator') {

            return response()->json([
                'dashboard' => 'coordinator',
                'message' => 'Welcome Coordinator',
                'user' => $user
            ]);
        }

        if ($user->role->name === 'supervisor') {

            return response()->json([
                'dashboard' => 'supervisor',
                'message' => 'Welcome Supervisor',
                'user' => $user
            ]);
        }

        return response()->json([
            'dashboard' => 'student',
            'message' => 'Welcome Student',
            'user' => $user
        ]);
    }
}