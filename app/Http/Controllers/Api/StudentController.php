<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index()
    {
        return Student::with('user')->get();
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required',
            'registration_number' => 'required|unique:students',
        ]);

        return Student::create($request->all());
    }

    public function show($id)
    {
        return Student::findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $student = Student::findOrFail($id);
        $student->update($request->all());

        return $student;
    }

    public function destroy($id)
    {
        Student::destroy($id);

        return response()->json(['message' => 'Deleted']);
    }
}
