<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class OrganizationController extends Controller
{
    public function index()
    {
        return Organization::with('organizationType')->get();
    }

    public function store(Request $request)
    {
        return Organization::create($request->all());
    }

    public function show($id)
    {
        return Organization::findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $org = Organization::findOrFail($id);
        $org->update($request->all());

        return $org;
    }

    public function destroy($id)
    {
        Organization::destroy($id);

        return response()->json(['message' => 'Deleted']);
    }
}
